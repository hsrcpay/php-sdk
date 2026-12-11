<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayObject;
use Hsrcpay\HsrcpayPublicClient;
use Hsrcpay\Model;
use Hsrcpay\Page;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

/**
 * Every endpoint of both clients: the exact method, path, query and JSON body on the wire, and the typed result.
 */
final class ResourcesWireTest extends TestCase
{
    /**
     * @return iterable<string, array{0: \Closure(HsrcpayClient): mixed, 1: string, 2: string, 3: array<array-key, mixed>|null, 4: ResponseInterface, 5: string}>
     */
    public static function secretCalls(): iterable
    {
        $one = static fn (string $fixture): ResponseInterface => MockHttpClient::ok(Fixtures::get($fixture));
        $many = static fn (string $fixture): ResponseInterface => MockHttpClient::ok([Fixtures::get($fixture)]);
        $page = static fn (string $fixture): ResponseInterface => MockHttpClient::page([Fixtures::get($fixture)]);

        // Payments
        yield 'payments.create' => [static fn (HsrcpayClient $c) => $c->payments->create(['amount' => 1999, 'currency' => 'USD', 'account_id' => 'acc_1', 'metadata' => []]), 'POST', '/v1/payments?account_id=acc_1', ['amount' => 1999, 'currency' => 'USD', 'metadata' => []], $one('payment'), Model\Payment::class];
        yield 'payments.retrieve' => [static fn (HsrcpayClient $c) => $c->payments->retrieve('pay_1', ['include_charges' => true, 'include_events' => false]), 'GET', '/v1/payments/pay_1?include_charges=true', null, $one('payment'), Model\Payment::class];
        yield 'payments.list' => [static fn (HsrcpayClient $c) => $c->payments->list(['page' => 2, 'limit' => 5, 'customer_id' => 'cus_1']), 'GET', '/v1/payments?page=2&limit=5&customer_id=cus_1', null, $page('payment'), Page::class];
        yield 'payments.confirm' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['id' => 'pm_1']]), 'POST', '/v1/payments/pay_1/confirm', ['payment_method' => ['id' => 'pm_1']], $one('confirmData'), Model\ConfirmedPayment::class];
        yield 'payments.capture' => [static fn (HsrcpayClient $c) => $c->payments->capture('pay_1'), 'POST', '/v1/payments/pay_1/capture', null, $one('payment'), Model\Payment::class];
        yield 'payments.cancel' => [static fn (HsrcpayClient $c) => $c->payments->cancel('pay_1'), 'POST', '/v1/payments/pay_1/cancel', null, $one('payment'), Model\Payment::class];
        yield 'payments.refund' => [static fn (HsrcpayClient $c) => $c->payments->refund('pay_1', ['reason' => 'CUSTOMER_REQUEST']), 'POST', '/v1/payments/pay_1/refund', ['reason' => 'CUSTOMER_REQUEST'], $one('payment'), Model\Payment::class];
        yield 'payments.refund (empty body)' => [static fn (HsrcpayClient $c) => $c->payments->refund('pay_1'), 'POST', '/v1/payments/pay_1/refund', [], $one('payment'), Model\Payment::class];
        yield 'payments.accept' => [static fn (HsrcpayClient $c) => $c->payments->accept('pay_1'), 'POST', '/v1/payments/pay_1/accept', null, $one('payment'), Model\Payment::class];
        yield 'payments.methods' => [static fn (HsrcpayClient $c) => $c->payments->methods('pay_1'), 'GET', '/v1/payments/pay_1/methods', null, $one('availableMethods'), Model\AvailableMethods::class];
        yield 'payments.timeline' => [static fn (HsrcpayClient $c) => $c->payments->timeline('pay_1', ['limit' => 10, 'starting_after' => 'evt_1']), 'GET', '/v1/payments/pay_1/timeline?limit=10&starting_after=evt_1', null, MockHttpClient::ok(['entries' => [Fixtures::get('timelineEntry')], 'has_more' => false]), Model\Timeline::class];
        yield 'charges.retrieve' => [static fn (HsrcpayClient $c) => $c->charges->retrieve('ch_1'), 'GET', '/v1/charges/ch_1', null, $one('charge'), Model\Charge::class];
        yield 'charges.list' => [static fn (HsrcpayClient $c) => $c->charges->list(['account_id' => 'acc_1', 'limit' => 5]), 'GET', '/v1/charges?account_id=acc_1&limit=5', null, $page('charge'), Page::class];
        yield 'refunds.retrieve' => [static fn (HsrcpayClient $c) => $c->refunds->retrieve('re_1'), 'GET', '/v1/refunds/re_1', null, $one('refund'), Model\Refund::class];
        yield 'refunds.list' => [static fn (HsrcpayClient $c) => $c->refunds->list(['charge_id' => 'ch_1']), 'GET', '/v1/refunds?charge_id=ch_1', null, $page('refund'), Page::class];
        yield 'disputes.list' => [static fn (HsrcpayClient $c) => $c->disputes->list(['status' => 'needs_response']), 'GET', '/v1/disputes?status=needs_response', null, $page('dispute'), Page::class];
        yield 'disputes.retrieve' => [static fn (HsrcpayClient $c) => $c->disputes->retrieve('dp_1', ['account_id' => 'acc_1']), 'GET', '/v1/disputes/dp_1?account_id=acc_1', null, $one('dispute'), Model\Dispute::class];
        yield 'disputes.update' => [static fn (HsrcpayClient $c) => $c->disputes->update('dp_1', ['account_id' => 'acc_1', 'submit' => true]), 'PATCH', '/v1/disputes/dp_1?account_id=acc_1', ['submit' => true], $one('dispute'), Model\Dispute::class];
        yield 'disputes.accept' => [static fn (HsrcpayClient $c) => $c->disputes->accept('dp_1'), 'POST', '/v1/disputes/dp_1/accept', [], $one('dispute'), Model\Dispute::class];
        yield 'disputes.createTest' => [static fn (HsrcpayClient $c) => $c->disputes->createTest(['payment_id' => 'pay_1']), 'POST', '/v1/disputes', ['payment_id' => 'pay_1'], $one('dispute'), Model\Dispute::class];
        yield 'disputes.closeTest' => [static fn (HsrcpayClient $c) => $c->disputes->closeTest('dp_1', ['outcome' => 'won']), 'POST', '/v1/disputes/dp_1/close', ['outcome' => 'won'], $one('dispute'), Model\Dispute::class];
        yield 'transactions.retrieve' => [static fn (HsrcpayClient $c) => $c->transactions->retrieve('pay_1'), 'GET', '/v1/transactions/pay_1', null, $one('transaction'), Model\Transaction::class];
        yield 'routingPlans.list' => [static fn (HsrcpayClient $c) => $c->routingPlans->list(['include_charges' => true]), 'GET', '/v1/routing-plans?include_charges=true', null, $page('routingPlan'), Page::class];
        yield 'routingPlans.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPlans->retrieve('rp_1'), 'GET', '/v1/routing-plans/rp_1', null, $one('routingPlan'), Model\RoutingPlan::class];
        yield 'routingPolicy.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPolicy->retrieve(), 'GET', '/v1/routing-policy', null, $one('routingPolicy'), Model\Policy::class];
        yield 'routingPolicy.save' => [static fn (HsrcpayClient $c) => $c->routingPolicy->save(['rules' => [], 'account_id' => 'acc_1']), 'PUT', '/v1/routing-policy?account_id=acc_1', ['rules' => []], $one('savedRoutingPolicy'), Model\SavedPolicy::class];
        yield 'routingPolicy.disable' => [static fn (HsrcpayClient $c) => $c->routingPolicy->disable(), 'DELETE', '/v1/routing-policy', null, $one('disabledRoutingPolicy'), Model\DisabledPolicy::class];
        yield 'routingPolicy.simulate' => [static fn (HsrcpayClient $c) => $c->routingPolicy->simulate(['sample' => ['amount_minor' => 1000, 'currency' => 'TRY', 'method' => ['kind' => 'card']]]), 'POST', '/v1/routing-policy/simulate', ['sample' => ['amount_minor' => 1000, 'currency' => 'TRY', 'method' => ['kind' => 'card']]], $one('routingSimulation'), Model\Simulation::class];
        yield 'routingPolicy.versions.list' => [static fn (HsrcpayClient $c) => $c->routingPolicy->versions->list(), 'GET', '/v1/routing-policy/versions', null, $page('routingPolicyVersion'), Page::class];
        yield 'routingPolicy.versions.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPolicy->versions->retrieve('rpv_1'), 'GET', '/v1/routing-policy/versions/rpv_1', null, $one('routingPolicy'), Model\Policy::class];
        yield 'paymentMethods.create' => [static fn (HsrcpayClient $c) => $c->paymentMethods->create(['kind' => 'wallet', 'customer_id' => 'cus_1', 'wallet' => ['brand' => 'paypal']]), 'POST', '/v1/payment-methods', ['kind' => 'wallet', 'customer_id' => 'cus_1', 'wallet' => ['brand' => 'paypal']], $one('walletPaymentMethod'), Model\PaymentMethod::class];
        yield 'paymentMethods.list' => [static fn (HsrcpayClient $c) => $c->paymentMethods->list(['customer_id' => 'cus_1']), 'GET', '/v1/payment-methods?customer_id=cus_1', null, $page('paymentMethod'), Page::class];
        yield 'paymentMethods.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentMethods->retrieve('pm_1'), 'GET', '/v1/payment-methods/pm_1', null, $one('cardPaymentMethod'), Model\PaymentMethod::class];
        yield 'paymentMethods.delete' => [static fn (HsrcpayClient $c) => $c->paymentMethods->delete('pm_1'), 'DELETE', '/v1/payment-methods/pm_1', null, MockHttpClient::noContent(), 'null'];
        yield 'paymentMethods.attach' => [static fn (HsrcpayClient $c) => $c->paymentMethods->attach('pm_1', ['customer_id' => 'cus_1']), 'POST', '/v1/payment-methods/pm_1/attach', ['customer_id' => 'cus_1'], $one('paymentMethod'), Model\PaymentMethod::class];
        yield 'paymentMethods.detach' => [static fn (HsrcpayClient $c) => $c->paymentMethods->detach('pm_1'), 'POST', '/v1/payment-methods/pm_1/detach', [], $one('paymentMethod'), Model\PaymentMethod::class];
        yield 'paymentProviders.list' => [static fn (HsrcpayClient $c) => $c->paymentProviders->list(['sandbox_mode' => false]), 'GET', '/v1/payment-providers?sandbox_mode=false', null, $page('paymentProvider'), Page::class];
        yield 'paymentProviders.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentProviders->retrieve('stripe', ['sandbox_mode' => true]), 'GET', '/v1/payment-providers/stripe?sandbox_mode=true', null, $one('paymentProvider'), Model\PaymentProvider::class];
        yield 'paymentProviderConfigs.list' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->list(), 'GET', '/v1/payment-provider-configs', null, $page('providerConfig'), Page::class];
        yield 'paymentProviderConfigs.create' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->create('acc_1', ['provider_identifier' => 'stripe', 'credentials' => ['secret_key' => 'x'], 'allowed_capabilities' => ['card'], 'name' => 'Stripe']), 'POST', '/v1/payment-provider-configs?account_id=acc_1', ['provider_identifier' => 'stripe', 'credentials' => ['secret_key' => 'x'], 'allowed_capabilities' => ['card'], 'name' => 'Stripe'], $one('providerConfig'), Model\PaymentProviderConfig::class];
        yield 'paymentProviderConfigs.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->retrieve('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1', null, $one('providerConfig'), Model\PaymentProviderConfig::class];
        yield 'paymentProviderConfigs.update' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->update('ppc_1', ['name' => 'Main']), 'PUT', '/v1/payment-provider-configs/ppc_1', ['name' => 'Main'], $one('providerConfig'), Model\PaymentProviderConfig::class];
        yield 'paymentProviderConfigs.delete' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->delete('ppc_1'), 'DELETE', '/v1/payment-provider-configs/ppc_1', null, MockHttpClient::ok(true), 'bool'];
        yield 'paymentProviderConfigs.routing' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->routing('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/routing', null, $one('configRouting'), Model\ConfigRouting::class];
        yield 'paymentProviderConfigs.feeRules.list' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->list('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/fee-rules', null, $many('feeRuleView'), 'list'];
        yield 'paymentProviderConfigs.feeRules.create' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->create('ppc_1', ['percent_bps' => 250, 'fixed_minor' => 30, 'fixed_currency' => 'TRY']), 'POST', '/v1/payment-provider-configs/ppc_1/fee-rules', ['percent_bps' => 250, 'fixed_minor' => 30, 'fixed_currency' => 'TRY'], $one('feeRuleView'), Model\FeeRule::class];
        yield 'paymentProviderConfigs.feeRules.update' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->update('ppc_1', 'fr_1', ['percent_bps' => 200]), 'PUT', '/v1/payment-provider-configs/ppc_1/fee-rules/fr_1', ['percent_bps' => 200], $one('feeRuleView'), Model\FeeRule::class];
        yield 'paymentProviderConfigs.feeRules.delete' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->delete('ppc_1', 'fr_1'), 'DELETE', '/v1/payment-provider-configs/ppc_1/fee-rules/fr_1', null, MockHttpClient::ok(true), 'bool'];
        yield 'paymentProviderConfigs.feeRules.options' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->options('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/fee-rules/options', null, $one('feeRuleOptions'), Model\FeeRuleOptions::class];

        // Customers and catalog
        yield 'customers.create' => [static fn (HsrcpayClient $c) => $c->customers->create(['name' => 'Ada', 'account_id' => 'acc_1']), 'POST', '/v1/customers?account_id=acc_1', ['name' => 'Ada'], $one('customer'), Model\Customer::class];
        yield 'customers.retrieve' => [static fn (HsrcpayClient $c) => $c->customers->retrieve('cus_1'), 'GET', '/v1/customers/cus_1', null, $one('customer'), Model\Customer::class];
        yield 'customers.list' => [static fn (HsrcpayClient $c) => $c->customers->list(['external_reference' => 'ext 1']), 'GET', '/v1/customers?external_reference=ext+1', null, $page('customer'), Page::class];
        yield 'customers.update' => [static fn (HsrcpayClient $c) => $c->customers->update('cus_1', ['email' => 'a@b.c']), 'PATCH', '/v1/customers/cus_1', ['email' => 'a@b.c'], $one('customer'), Model\Customer::class];
        yield 'customers.delete' => [static fn (HsrcpayClient $c) => $c->customers->delete('cus_1'), 'DELETE', '/v1/customers/cus_1', null, MockHttpClient::noContent(), 'null'];
        yield 'customers.addresses.create' => [static fn (HsrcpayClient $c) => $c->customers->addresses->create('cus_1', ['type' => 'billing', 'is_default' => true, 'country' => 'TR']), 'POST', '/v1/customers/cus_1/addresses', ['type' => 'billing', 'is_default' => true, 'country' => 'TR'], $one('address'), Model\CustomerAddress::class];
        yield 'customers.addresses.update' => [static fn (HsrcpayClient $c) => $c->customers->addresses->update('cus_1', 'adr_1', ['city' => 'Izmir']), 'PATCH', '/v1/customers/cus_1/addresses/adr_1', ['city' => 'Izmir'], $one('address'), Model\CustomerAddress::class];
        yield 'customers.addresses.markPrimary' => [static fn (HsrcpayClient $c) => $c->customers->addresses->markPrimary('cus_1', 'adr_1'), 'POST', '/v1/customers/cus_1/addresses/adr_1/mark-primary', [], $one('address'), Model\CustomerAddress::class];
        yield 'customers.addresses.delete' => [static fn (HsrcpayClient $c) => $c->customers->addresses->delete('cus_1', 'adr_1'), 'DELETE', '/v1/customers/cus_1/addresses/adr_1', null, MockHttpClient::noContent(), 'null'];
        yield 'customers.credits.balance' => [static fn (HsrcpayClient $c) => $c->customers->credits->balance('cus_1', ['currency' => 'USD']), 'GET', '/v1/customers/cus_1/credits/balance?currency=USD', null, $many('customerCreditBalance'), 'list'];
        yield 'customers.credits.transactions' => [static fn (HsrcpayClient $c) => $c->customers->credits->transactions('cus_1', ['type' => 'issue']), 'GET', '/v1/customers/cus_1/credits/transactions?type=issue', null, $page('customerCreditTransaction'), Page::class];
        yield 'customers.credits.issue' => [static fn (HsrcpayClient $c) => $c->customers->credits->issue('cus_1', ['amount' => 500, 'currency' => 'USD', 'reason' => 'goodwill']), 'POST', '/v1/customers/cus_1/credits/issue', ['amount' => 500, 'currency' => 'USD', 'reason' => 'goodwill'], $one('customerCreditTransaction'), Model\CustomerCreditTransaction::class];
        yield 'customers.credits.apply' => [static fn (HsrcpayClient $c) => $c->customers->credits->apply('cus_1', ['invoice_id' => 'in_1']), 'POST', '/v1/customers/cus_1/credits/apply', ['invoice_id' => 'in_1'], $one('customerCreditTransaction'), Model\CustomerCreditTransaction::class];
        yield 'customers.credits.adjust' => [static fn (HsrcpayClient $c) => $c->customers->credits->adjust('cus_1', ['amount' => -100, 'currency' => 'USD', 'reason' => 'fix']), 'POST', '/v1/customers/cus_1/credits/adjust', ['amount' => -100, 'currency' => 'USD', 'reason' => 'fix'], $one('customerCreditTransaction'), Model\CustomerCreditTransaction::class];
        yield 'customers.entitlements.active' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->active('cus_1'), 'GET', '/v1/customers/cus_1/active-entitlements', null, $many('resolvedEntitlement'), 'list'];
        yield 'customers.entitlements.grants.list' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->list('cus_1'), 'GET', '/v1/customers/cus_1/entitlement-grants', null, $page('grant'), Page::class];
        yield 'customers.entitlements.grants.create' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->create('cus_1', ['feature_id' => 'feat_1', 'value' => ['type' => 'capacity', 'limit' => 5]]), 'POST', '/v1/customers/cus_1/entitlement-grants', ['feature_id' => 'feat_1', 'value' => ['type' => 'capacity', 'limit' => 5]], $one('grant'), Model\EntitlementGrant::class];
        yield 'customers.entitlements.grants.revoke' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->revoke('cus_1', 'gr_1'), 'DELETE', '/v1/customers/cus_1/entitlement-grants/gr_1', null, $one('grant'), Model\EntitlementGrant::class];
        yield 'customers.entitlements.creditLedger.list' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->creditLedger->list('cus_1', ['feature' => 'api_calls']), 'GET', '/v1/customers/cus_1/credit-ledger?feature=api_calls', null, $page('creditLedgerEntry'), Page::class];
        yield 'customers.entitlements.creditLedger.adjust' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->creditLedger->adjust('cus_1', ['feature' => 'api_calls', 'amount' => '10', 'reason' => 'bonus', 'idempotency_key' => 'adj_1', 'account_id' => 'acc_1']), 'POST', '/v1/customers/cus_1/credit-ledger/adjustments?account_id=acc_1', ['feature' => 'api_calls', 'amount' => '10', 'reason' => 'bonus', 'idempotency_key' => 'adj_1'], $one('creditAdjustment'), Model\CreditAdjustment::class];
        yield 'entitlements.check' => [static fn (HsrcpayClient $c) => $c->entitlements->check(['customer_id' => 'cus_1', 'lookup_key' => 'seats']), 'POST', '/v1/entitlements/check', ['customer_id' => 'cus_1', 'lookup_key' => 'seats'], $one('checkAllowed'), Model\EntitlementCheck::class];
        yield 'products.create' => [static fn (HsrcpayClient $c) => $c->products->create(['name' => 'Pro', 'account_id' => 'acc_1']), 'POST', '/v1/products', ['name' => 'Pro', 'account_id' => 'acc_1'], $one('product'), Model\Product::class];
        yield 'products.retrieve' => [static fn (HsrcpayClient $c) => $c->products->retrieve('prod_1'), 'GET', '/v1/products/prod_1', null, $one('product'), Model\Product::class];
        yield 'products.usage' => [static fn (HsrcpayClient $c) => $c->products->usage('prod_1'), 'GET', '/v1/products/prod_1/usage', null, $one('productUsage'), Model\ProductUsage::class];
        yield 'products.list' => [static fn (HsrcpayClient $c) => $c->products->list(['status' => 'active']), 'GET', '/v1/products?status=active', null, $page('product'), Page::class];
        yield 'products.update' => [static fn (HsrcpayClient $c) => $c->products->update('prod_1', ['name' => 'Pro 2']), 'PUT', '/v1/products/prod_1', ['name' => 'Pro 2'], $one('product'), Model\Product::class];
        yield 'products.updateStatus' => [static fn (HsrcpayClient $c) => $c->products->updateStatus('prod_1', 'archived'), 'POST', '/v1/products/prod_1/status', ['status' => 'archived'], $one('product'), Model\Product::class];
        yield 'products.delete' => [static fn (HsrcpayClient $c) => $c->products->delete('prod_1'), 'DELETE', '/v1/products/prod_1', null, MockHttpClient::ok(['success' => true]), 'bool'];
        yield 'products.prices.list' => [static fn (HsrcpayClient $c) => $c->products->prices->list('prod_1'), 'GET', '/v1/products/prod_1/prices', null, $page('price'), Page::class];
        yield 'products.prices.create' => [static fn (HsrcpayClient $c) => $c->products->prices->create('prod_1', ['type' => 'one_time', 'currency' => 'USD', 'amount' => 999]), 'POST', '/v1/products/prod_1/prices', ['type' => 'one_time', 'currency' => 'USD', 'amount' => 999], $one('price'), Model\Price::class];
        yield 'products.prices.retrieve' => [static fn (HsrcpayClient $c) => $c->products->prices->retrieve('prod_1', 'price_1'), 'GET', '/v1/products/prod_1/prices/price_1', null, $one('price'), Model\Price::class];
        yield 'products.prices.update' => [static fn (HsrcpayClient $c) => $c->products->prices->update('prod_1', 'price_1', ['name' => 'Monthly']), 'PUT', '/v1/products/prod_1/prices/price_1', ['name' => 'Monthly'], $one('price'), Model\Price::class];
        yield 'products.prices.updateStatus' => [static fn (HsrcpayClient $c) => $c->products->prices->updateStatus('prod_1', 'price_1', 'inactive'), 'POST', '/v1/products/prod_1/prices/price_1/status', ['status' => 'inactive'], $one('price'), Model\Price::class];
        yield 'products.features.list' => [static fn (HsrcpayClient $c) => $c->products->features->list('prod_1'), 'GET', '/v1/products/prod_1/features', null, $many('productFeature'), 'list'];
        yield 'products.features.set' => [static fn (HsrcpayClient $c) => $c->products->features->set('prod_1', 'feat_1', ['value' => ['type' => 'boolean'], 'account_id' => 'acc_1']), 'PUT', '/v1/products/prod_1/features/feat_1?account_id=acc_1', ['value' => ['type' => 'boolean']], $one('productFeature'), Model\ProductFeature::class];
        yield 'products.features.remove' => [static fn (HsrcpayClient $c) => $c->products->features->remove('prod_1', 'feat_1', ['price_id' => 'price_1']), 'DELETE', '/v1/products/prod_1/features/feat_1?price_id=price_1', null, MockHttpClient::noContent(), 'null'];
        yield 'prices.list' => [static fn (HsrcpayClient $c) => $c->prices->list(['lookup_keys' => ['pro_monthly', 'pro_yearly']]), 'GET', '/v1/prices?lookup_keys=pro_monthly%2Cpro_yearly', null, $page('price'), Page::class];
        yield 'prices.retrieve' => [static fn (HsrcpayClient $c) => $c->prices->retrieve('price_1'), 'GET', '/v1/prices/price_1', null, $one('price'), Model\Price::class];
        yield 'checkoutSessions.create' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->create(['amount' => 1500, 'currency' => 'TRY', 'account_id' => 'acc_1']), 'POST', '/v1/checkout-sessions?account_id=acc_1', ['amount' => 1500, 'currency' => 'TRY'], $one('checkoutSession'), Model\CheckoutSession::class];
        yield 'checkoutSessions.retrieve' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->retrieve('cs_1'), 'GET', '/v1/checkout-sessions/cs_1', null, $one('checkoutSession'), Model\CheckoutSession::class];
        yield 'checkoutSessions.list' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->list(), 'GET', '/v1/checkout-sessions', null, $page('checkoutSession'), Page::class];
        yield 'checkoutSessions.update' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->update('cs_1', ['metadata' => ['order' => '42']]), 'PUT', '/v1/checkout-sessions/cs_1', ['metadata' => ['order' => '42']], $one('checkoutSession'), Model\CheckoutSession::class];
        yield 'checkoutSessions.expire' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->expire('cs_1'), 'POST', '/v1/checkout-sessions/cs_1/expire', null, $one('checkoutSession'), Model\CheckoutSession::class];
        yield 'checkoutSessions.search' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->search(['q' => 'order', 'account_id' => 'acc_1']), 'GET', '/v1/checkout-sessions/search?q=order&account_id=acc_1', null, $many('checkoutSession'), 'list'];
        yield 'paymentLinks.create' => [static fn (HsrcpayClient $c) => $c->paymentLinks->create(['name' => 'Donate', 'amount_mode' => 'CUSTOMER_INPUT', 'currency' => 'USD', 'account_id' => 'acc_1']), 'POST', '/v1/payment-links?account_id=acc_1', ['name' => 'Donate', 'amount_mode' => 'CUSTOMER_INPUT', 'currency' => 'USD'], $one('paymentLink'), Model\PaymentLink::class];
        yield 'paymentLinks.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentLinks->retrieve('pl_1'), 'GET', '/v1/payment-links/pl_1', null, $one('paymentLink'), Model\PaymentLink::class];
        yield 'paymentLinks.list' => [static fn (HsrcpayClient $c) => $c->paymentLinks->list(), 'GET', '/v1/payment-links', null, $page('paymentLink'), Page::class];
        yield 'paymentLinks.update' => [static fn (HsrcpayClient $c) => $c->paymentLinks->update('pl_1', ['name' => 'Tip']), 'PATCH', '/v1/payment-links/pl_1', ['name' => 'Tip'], $one('paymentLink'), Model\PaymentLink::class];
        yield 'paymentLinks.archive' => [static fn (HsrcpayClient $c) => $c->paymentLinks->archive('pl_1'), 'POST', '/v1/payment-links/pl_1/archive', null, $one('paymentLink'), Model\PaymentLink::class];
        yield 'paymentLinks.open' => [static fn (HsrcpayClient $c) => $c->paymentLinks->open('pl_1', ['checkout_base_url' => 'https://pay.test']), 'POST', '/v1/payment-links/pl_1/open', ['checkout_base_url' => 'https://pay.test'], MockHttpClient::ok(['checkout_session' => Fixtures::get('checkoutSession'), 'redirect_url' => 'https://pay.test/tok_1']), Model\OpenedPaymentLink::class];
        yield 'paymentLinks.stats' => [static fn (HsrcpayClient $c) => $c->paymentLinks->stats('pl_1'), 'GET', '/v1/payment-links/pl_1/stats', null, $one('paymentLinkStats'), Model\PaymentLinkStats::class];

        // Billing
        yield 'subscriptions.create' => [static fn (HsrcpayClient $c) => $c->subscriptions->create(['customer_id' => 'cus_1', 'currency' => 'USD', 'items' => [['price_id' => 'price_1']], 'account_id' => 'acc_1']), 'POST', '/v1/subscriptions?account_id=acc_1', ['customer_id' => 'cus_1', 'currency' => 'USD', 'items' => [['price_id' => 'price_1']]], $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.list' => [static fn (HsrcpayClient $c) => $c->subscriptions->list(['customer_id' => 'cus_1']), 'GET', '/v1/subscriptions?customer_id=cus_1', null, $page('subscription'), Page::class];
        yield 'subscriptions.retrieve' => [static fn (HsrcpayClient $c) => $c->subscriptions->retrieve('sub_1'), 'GET', '/v1/subscriptions/sub_1', null, $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.update' => [static fn (HsrcpayClient $c) => $c->subscriptions->update('sub_1', ['days_until_due' => 7]), 'PATCH', '/v1/subscriptions/sub_1', ['subscription' => ['days_until_due' => 7]], $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.cancel' => [static fn (HsrcpayClient $c) => $c->subscriptions->cancel('sub_1', ['cancel_at_period_end' => true]), 'POST', '/v1/subscriptions/sub_1/cancel', ['cancel' => ['cancel_at_period_end' => true]], $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.cancel (defaults)' => [static fn (HsrcpayClient $c) => $c->subscriptions->cancel('sub_1'), 'POST', '/v1/subscriptions/sub_1/cancel', ['cancel' => []], $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.resume' => [static fn (HsrcpayClient $c) => $c->subscriptions->resume('sub_1'), 'POST', '/v1/subscriptions/sub_1/resume', null, $one('subscription'), Model\Subscription::class];
        yield 'subscriptions.changes.list' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->list('sub_1'), 'GET', '/v1/subscriptions/sub_1/changes', null, $many('subscriptionChange'), 'list'];
        yield 'subscriptions.changes.schedule' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->schedule('sub_1', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2']), 'POST', '/v1/subscriptions/sub_1/changes', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2'], $one('subscriptionChange'), Model\SubscriptionChange::class];
        yield 'subscriptions.changes.preview' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->preview('sub_1', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2']), 'POST', '/v1/subscriptions/sub_1/changes/preview', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2'], $one('subscriptionChangePreview'), Model\SubscriptionChangePreview::class];
        yield 'subscriptions.changes.cancel' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->cancel('sub_1', 'chg_1'), 'POST', '/v1/subscriptions/sub_1/changes/chg_1/cancel', [], $one('subscriptionChange'), Model\SubscriptionChange::class];
        yield 'invoices.create' => [static fn (HsrcpayClient $c) => $c->invoices->create(['customer_id' => 'cus_1', 'currency' => 'USD', 'account_id' => 'acc_1']), 'POST', '/v1/invoices?account_id=acc_1', ['customer_id' => 'cus_1', 'currency' => 'USD'], $one('invoice'), Model\Invoice::class];
        yield 'invoices.list' => [static fn (HsrcpayClient $c) => $c->invoices->list(['status' => 'open']), 'GET', '/v1/invoices?status=open', null, $page('invoice'), Page::class];
        yield 'invoices.retrieve' => [static fn (HsrcpayClient $c) => $c->invoices->retrieve('in_1'), 'GET', '/v1/invoices/in_1', null, $one('invoice'), Model\Invoice::class];
        yield 'invoices.update' => [static fn (HsrcpayClient $c) => $c->invoices->update('in_1', ['description' => 'Thanks']), 'PATCH', '/v1/invoices/in_1', ['invoice' => ['description' => 'Thanks']], $one('invoice'), Model\Invoice::class];
        yield 'invoices.delete' => [static fn (HsrcpayClient $c) => $c->invoices->delete('in_1'), 'DELETE', '/v1/invoices/in_1', null, MockHttpClient::noContent(), 'null'];
        yield 'invoices.finalize' => [static fn (HsrcpayClient $c) => $c->invoices->finalize('in_1'), 'POST', '/v1/invoices/in_1/finalize', null, $one('invoice'), Model\Invoice::class];
        yield 'invoices.markPaid' => [static fn (HsrcpayClient $c) => $c->invoices->markPaid('in_1'), 'POST', '/v1/invoices/in_1/mark-paid', null, $one('invoice'), Model\Invoice::class];
        yield 'invoices.markUncollectible' => [static fn (HsrcpayClient $c) => $c->invoices->markUncollectible('in_1'), 'POST', '/v1/invoices/in_1/mark-uncollectible', null, $one('invoice'), Model\Invoice::class];
        yield 'invoices.void' => [static fn (HsrcpayClient $c) => $c->invoices->void('in_1'), 'POST', '/v1/invoices/in_1/void', null, $one('invoice'), Model\Invoice::class];
        yield 'invoices.lines.add' => [static fn (HsrcpayClient $c) => $c->invoices->lines->add('in_1', ['type' => 'custom', 'description' => 'Setup', 'amount' => 1000, 'currency' => 'USD']), 'POST', '/v1/invoices/in_1/lines', ['type' => 'custom', 'description' => 'Setup', 'amount' => 1000, 'currency' => 'USD'], $one('invoiceLine'), Model\InvoiceLineItem::class];
        yield 'invoices.lines.update' => [static fn (HsrcpayClient $c) => $c->invoices->lines->update('in_1', 'il_1', ['quantity' => 2]), 'PATCH', '/v1/invoices/in_1/lines/il_1', ['line' => ['quantity' => 2]], $one('invoiceLine'), Model\InvoiceLineItem::class];
        yield 'invoices.lines.remove' => [static fn (HsrcpayClient $c) => $c->invoices->lines->remove('in_1', 'il_1'), 'DELETE', '/v1/invoices/in_1/lines/il_1', null, MockHttpClient::noContent(), 'null'];
        yield 'billingSettings.retrieve' => [static fn (HsrcpayClient $c) => $c->billingSettings->retrieve(['account_id' => 'acc_1']), 'GET', '/v1/billing/settings?account_id=acc_1', null, $one('billingSettings'), Model\BillingSettings::class];
        yield 'billingSettings.update' => [static fn (HsrcpayClient $c) => $c->billingSettings->update(['dunning' => ['enabled' => true], 'account_id' => 'acc_1']), 'PATCH', '/v1/billing/settings?account_id=acc_1', ['dunning' => ['enabled' => true]], $one('billingSettings'), Model\BillingSettings::class];
        yield 'features.create' => [static fn (HsrcpayClient $c) => $c->features->create(['lookup_key' => 'seats', 'name' => 'Seats', 'type' => 'capacity']), 'POST', '/v1/features', ['lookup_key' => 'seats', 'name' => 'Seats', 'type' => 'capacity'], $one('feature'), Model\Feature::class];
        yield 'features.list' => [static fn (HsrcpayClient $c) => $c->features->list(['status' => 'archived']), 'GET', '/v1/features?status=archived', null, $page('feature'), Page::class];
        yield 'features.retrieve' => [static fn (HsrcpayClient $c) => $c->features->retrieve('feat_1'), 'GET', '/v1/features/feat_1', null, $one('feature'), Model\Feature::class];
        yield 'features.update' => [static fn (HsrcpayClient $c) => $c->features->update('feat_1', ['name' => 'Users', 'account_id' => 'acc_1']), 'PATCH', '/v1/features/feat_1?account_id=acc_1', ['name' => 'Users'], $one('feature'), Model\Feature::class];
        yield 'features.archive' => [static fn (HsrcpayClient $c) => $c->features->archive('feat_1'), 'POST', '/v1/features/feat_1/archive', null, $one('feature'), Model\Feature::class];
        yield 'meters.create' => [static fn (HsrcpayClient $c) => $c->meters->create(['event_name' => 'api_call', 'display_name' => 'API calls', 'aggregation' => 'count']), 'POST', '/v1/billing/meters', ['event_name' => 'api_call', 'display_name' => 'API calls', 'aggregation' => 'count'], $one('meter'), Model\Meter::class];
        yield 'meters.list' => [static fn (HsrcpayClient $c) => $c->meters->list(), 'GET', '/v1/billing/meters', null, $page('meter'), Page::class];
        yield 'meters.retrieve' => [static fn (HsrcpayClient $c) => $c->meters->retrieve('mtr_1'), 'GET', '/v1/billing/meters/mtr_1', null, $one('meter'), Model\Meter::class];
        yield 'meters.update' => [static fn (HsrcpayClient $c) => $c->meters->update('mtr_1', ['display_name' => 'Calls']), 'PATCH', '/v1/billing/meters/mtr_1', ['display_name' => 'Calls'], $one('meter'), Model\Meter::class];
        yield 'meters.deactivate' => [static fn (HsrcpayClient $c) => $c->meters->deactivate('mtr_1'), 'POST', '/v1/billing/meters/mtr_1/deactivate', null, $one('meter'), Model\Meter::class];
        yield 'meters.reactivate' => [static fn (HsrcpayClient $c) => $c->meters->reactivate('mtr_1', ['account_id' => 'acc_1']), 'POST', '/v1/billing/meters/mtr_1/reactivate?account_id=acc_1', null, $one('meter'), Model\Meter::class];
        yield 'meters.eventSummaries' => [static fn (HsrcpayClient $c) => $c->meters->eventSummaries('mtr_1', ['customer_id' => 'cus_1', 'start_time' => '2026-01-01T00:00:00Z', 'end_time' => '2026-01-02T00:00:00Z']), 'GET', '/v1/billing/meters/mtr_1/event-summaries?customer_id=cus_1&start_time=2026-01-01T00%3A00%3A00Z&end_time=2026-01-02T00%3A00%3A00Z', null, $many('meterSummary'), 'list'];
        yield 'meterEvents.ingest (single)' => [static fn (HsrcpayClient $c) => $c->meterEvents->ingest(['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1'], 'account_id' => 'acc_1']), 'POST', '/v1/billing/meter-events?account_id=acc_1', ['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']], $many('ingestItem'), 'list'];
        yield 'meterEvents.ingest (batch)' => [static fn (HsrcpayClient $c) => $c->meterEvents->ingest(['events' => [['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']]]]), 'POST', '/v1/billing/meter-events', ['events' => [['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']]]], $many('ingestItem'), 'list'];

        // Account
        yield 'account.retrieve' => [static fn (HsrcpayClient $c) => $c->account->retrieve('acc_1'), 'GET', '/v1/accounts/acc_1', null, $one('account'), Model\Account::class];
        yield 'account.update' => [static fn (HsrcpayClient $c) => $c->account->update('acc_1', ['name' => 'Shop']), 'PUT', '/v1/accounts/acc_1', ['name' => 'Shop'], $one('account'), Model\Account::class];
        yield 'account.settings.retrieve' => [static fn (HsrcpayClient $c) => $c->account->settings->retrieve('acc_1'), 'GET', '/v1/accounts/acc_1/settings', null, $one('accountSettings'), Model\AccountSettings::class];
        yield 'account.settings.update' => [static fn (HsrcpayClient $c) => $c->account->settings->update('acc_1', ['changes' => ['payments.capture_delay' => null]]), 'PATCH', '/v1/accounts/acc_1/settings', ['changes' => ['payments.capture_delay' => null]], $one('accountSettings'), Model\AccountSettings::class];
        yield 'account.settings.audit' => [static fn (HsrcpayClient $c) => $c->account->settings->audit('acc_1', ['limit' => 10]), 'GET', '/v1/accounts/acc_1/settings/audit?limit=10', null, $many('settingsAuditEntry'), 'list'];
        yield 'account.activity.list' => [static fn (HsrcpayClient $c) => $c->account->activity->list('acc_1', ['actor_type' => ['user', 'api_key']]), 'GET', '/v1/accounts/acc_1/activity?actor_type=user%2Capi_key', null, $one('activityPage'), Model\AccountActivityPage::class];
        yield 'account.activity.retrieve' => [static fn (HsrcpayClient $c) => $c->account->activity->retrieve('acc_1', 'evt_1'), 'GET', '/v1/accounts/acc_1/activity/evt_1', null, $one('activityEvent'), Model\AccountActivityEvent::class];
        yield 'webhooks.list' => [static fn (HsrcpayClient $c) => $c->webhooks->list(), 'GET', '/v1/webhooks', null, $many('webhook'), 'list'];
        yield 'webhooks.create' => [static fn (HsrcpayClient $c) => $c->webhooks->create(['endpoint' => 'https://shop.test/hook', 'enabled_events' => ['payment.succeeded'], 'account_id' => 'acc_1']), 'POST', '/v1/webhooks?account_id=acc_1', ['endpoint' => 'https://shop.test/hook', 'enabled_events' => ['payment.succeeded']], $one('webhook'), Model\Webhook::class];
        yield 'webhooks.retrieve' => [static fn (HsrcpayClient $c) => $c->webhooks->retrieve('wh_1'), 'GET', '/v1/webhooks/wh_1', null, $one('webhook'), Model\Webhook::class];
        yield 'webhooks.update' => [static fn (HsrcpayClient $c) => $c->webhooks->update('wh_1', ['enabled_events' => ['*']]), 'PUT', '/v1/webhooks/wh_1', ['enabled_events' => ['*']], $one('webhook'), Model\Webhook::class];
        yield 'webhooks.delete' => [static fn (HsrcpayClient $c) => $c->webhooks->delete('wh_1'), 'DELETE', '/v1/webhooks/wh_1', null, MockHttpClient::noContent(), 'null'];
        yield 'webhooks.secret' => [static fn (HsrcpayClient $c) => $c->webhooks->secret('wh_1'), 'GET', '/v1/webhooks/wh_1/secret', null, $one('webhookSecret'), Model\WebhookSecret::class];
        yield 'webhooks.deliveries.list' => [static fn (HsrcpayClient $c) => $c->webhooks->deliveries->list(['webhook_id' => 'wh_1']), 'GET', '/v1/webhooks/deliveries?webhook_id=wh_1', null, $page('webhookDelivery'), Page::class];
        yield 'webhooks.deliveries.retrieve' => [static fn (HsrcpayClient $c) => $c->webhooks->deliveries->retrieve('whd_1'), 'GET', '/v1/webhooks/deliveries/whd_1', null, $one('webhookDelivery'), Model\WebhookDelivery::class];
        yield 'reports.paymentsSummary' => [static fn (HsrcpayClient $c) => $c->reports->paymentsSummary(['from' => '2026-01-01', 'to' => '2026-01-31']), 'GET', '/v1/reports/payments-summary?from=2026-01-01&to=2026-01-31', null, $one('paymentsSummary'), Model\PaymentsSummary::class];
        yield 'reports.export' => [static fn (HsrcpayClient $c) => $c->reports->export(['type' => 'payments', 'from' => '2026-01-01', 'to' => '2026-01-31', 'account_id' => 'acc_1']), 'POST', '/v1/reports/export?account_id=acc_1', ['type' => 'payments', 'from' => '2026-01-01', 'to' => '2026-01-31'], $one('reportExport'), Model\ReportExport::class];
        yield 'search.query' => [static fn (HsrcpayClient $c) => $c->search->query('ada lovelace/1', ['account_id' => 'acc_1', 'category' => 'customers']), 'GET', '/v1/search/ada%20lovelace%2F1?account_id=acc_1&category=customers', null, $many('searchHit'), 'list'];
    }

    /**
     * @param \Closure(HsrcpayClient): mixed $call
     * @param array<array-key, mixed>|null   $body
     */
    #[DataProvider('secretCalls')]
    public function testSecretClientWire(\Closure $call, string $method, string $target, ?array $body, ResponseInterface $reply, string $result): void
    {
        $http = new MockHttpClient($reply);
        $value = $call(TestClient::secret($http));

        $this->assertWire($http, $method, $target, $body);
        $this->assertResult($value, $result);
    }

    /**
     * @return iterable<string, array{0: \Closure(HsrcpayPublicClient): mixed, 1: string, 2: string, 3: array<array-key, mixed>|null, 4: ResponseInterface, 5: string}>
     */
    public static function publicCalls(): iterable
    {
        yield 'checkoutSessions.retrieveByToken' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->retrieveByToken('tok_1'), 'GET', '/v1/checkout-sessions/token/tok_1', null, MockHttpClient::ok(Fixtures::get('hostedCheckoutSession')), Model\CheckoutSession::class];
        yield 'checkoutSessions.updateAmount' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->updateAmount('tok_1', ['amount' => 2500]), 'PATCH', '/v1/checkout-sessions/token/tok_1/amount', ['amount' => 2500], MockHttpClient::ok(Fixtures::get('checkoutSession')), Model\CheckoutSession::class];
        yield 'checkoutSessions.prepare' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->prepare('tok_1', ['payer' => ['email' => 'a@b.c']]), 'POST', '/v1/checkout-sessions/token/tok_1/prepare', ['payer' => ['email' => 'a@b.c']], MockHttpClient::ok(['payment' => Fixtures::get('payment'), 'checkout_session' => Fixtures::get('checkoutSession')]), Model\PreparedCheckout::class];
        yield 'payments.retrieve' => [static fn (HsrcpayPublicClient $c) => $c->payments->retrieve('pay_1'), 'GET', '/v1/payments/pay_1', null, MockHttpClient::ok(Fixtures::get('payment')), Model\Payment::class];
        yield 'payments.confirm' => [static fn (HsrcpayPublicClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'card', 'data' => ['name' => 'A', 'pan' => '4242424242424242', 'month' => '12', 'year' => '2030', 'cvv' => '123']]]), 'POST', '/v1/payments/pay_1/confirm', ['payment_method' => ['type' => 'card', 'data' => ['name' => 'A', 'pan' => '4242424242424242', 'month' => '12', 'year' => '2030', 'cvv' => '123']]], MockHttpClient::ok(Fixtures::get('confirmData')), Model\ConfirmedPayment::class];
        yield 'payments.methods' => [static fn (HsrcpayPublicClient $c) => $c->payments->methods('pay_1'), 'GET', '/v1/payments/pay_1/methods', null, MockHttpClient::ok(Fixtures::get('availableMethods')), Model\AvailableMethods::class];
        yield 'payments.timeline' => [static fn (HsrcpayPublicClient $c) => $c->payments->timeline('pay_1'), 'GET', '/v1/payments/pay_1/timeline', null, MockHttpClient::ok(['entries' => [], 'has_more' => false]), Model\Timeline::class];
    }

    /**
     * @param \Closure(HsrcpayPublicClient): mixed $call
     * @param array<array-key, mixed>|null         $body
     */
    #[DataProvider('publicCalls')]
    public function testPublicClientWire(\Closure $call, string $method, string $target, ?array $body, ResponseInterface $reply, string $result): void
    {
        $http = new MockHttpClient($reply);
        $value = $call(TestClient::publishable($http));

        $this->assertWire($http, $method, $target, $body);
        self::assertSame('Bearer '.TestClient::PUBLISHABLE_KEY, $http->last()->getHeaderLine('Authorization'));
        $this->assertResult($value, $result);
    }

    /**
     * @param array<array-key, mixed>|null $body
     */
    private function assertWire(MockHttpClient $http, string $method, string $target, ?array $body): void
    {
        self::assertCount(1, $http->requests);
        $request = $http->last();
        self::assertSame($method, $request->getMethod());
        self::assertSame('https://api.test'.$target, (string) $request->getUri());
        self::assertSame($body, $http->lastJson());
        if (null === $body) {
            self::assertFalse($request->hasHeader('Content-Type'));
        } else {
            self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            // An empty object must go out as `{}`, never as `[]`.
            self::assertStringNotContainsString(':[]', str_replace('"rules":[]', '', (string) $request->getBody()));
            if ([] === $body) {
                self::assertSame('{}', (string) $request->getBody());
            }
        }
    }

    private function assertResult(mixed $value, string $result): void
    {
        match ($result) {
            'null' => self::assertNull($value),
            'bool' => self::assertTrue($value),
            'list' => self::assertContainsOnlyInstancesOf(HsrcpayObject::class, \is_array($value) ? $value : [null]),
            default => class_exists($result) ? self::assertInstanceOf($result, $value) : self::fail("Unknown result type {$result}"),
        };
        if ('list' === $result) {
            self::assertIsArray($value);
            self::assertCount(1, $value);
        }
        if ($value instanceof Page) {
            self::assertCount(1, $value->data);
            self::assertContainsOnlyInstancesOf(HsrcpayObject::class, $value->data);
        }
    }
}
