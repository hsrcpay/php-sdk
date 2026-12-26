<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;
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
        yield 'payments.create' => [static fn (HsrcpayClient $c) => $c->payments->create(['amount' => 1999, 'currency' => 'USD', 'account_id' => 'acc_1', 'metadata' => []]), 'POST', '/v1/payments?account_id=acc_1', ['amount' => 1999, 'currency' => 'USD', 'metadata' => []], $one('payment'), 'object'];
        yield 'payments.retrieve' => [static fn (HsrcpayClient $c) => $c->payments->retrieve('pay_1', ['include_charges' => true, 'include_events' => false]), 'GET', '/v1/payments/pay_1?include_charges=true&include_events=false', null, $one('payment'), 'object'];
        yield 'payments.list' => [static fn (HsrcpayClient $c) => $c->payments->list(['page' => 2, 'limit' => 5, 'customer_id' => 'cus_1']), 'GET', '/v1/payments?page=2&limit=5&customer_id=cus_1', null, $page('payment'), 'page'];
        yield 'payments.confirm' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['id' => 'pm_1']]), 'POST', '/v1/payments/pay_1/confirm', ['payment_method' => ['id' => 'pm_1']], $one('confirmData'), 'object'];
        yield 'payments.capture' => [static fn (HsrcpayClient $c) => $c->payments->capture('pay_1'), 'POST', '/v1/payments/pay_1/capture', null, $one('payment'), 'object'];
        yield 'payments.cancel' => [static fn (HsrcpayClient $c) => $c->payments->cancel('pay_1'), 'POST', '/v1/payments/pay_1/cancel', null, $one('payment'), 'object'];
        yield 'payments.refund' => [static fn (HsrcpayClient $c) => $c->payments->refund('pay_1', ['reason' => 'CUSTOMER_REQUEST']), 'POST', '/v1/payments/pay_1/refund', ['reason' => 'CUSTOMER_REQUEST'], $one('payment'), 'object'];
        yield 'payments.refund (empty body)' => [static fn (HsrcpayClient $c) => $c->payments->refund('pay_1'), 'POST', '/v1/payments/pay_1/refund', [], $one('payment'), 'object'];
        yield 'payments.accept' => [static fn (HsrcpayClient $c) => $c->payments->accept('pay_1'), 'POST', '/v1/payments/pay_1/accept', null, $one('payment'), 'object'];
        yield 'payments.methods' => [static fn (HsrcpayClient $c) => $c->payments->methods('pay_1'), 'GET', '/v1/payments/pay_1/methods', null, $one('availableMethods'), 'object'];
        yield 'payments.timeline' => [static fn (HsrcpayClient $c) => $c->payments->timeline('pay_1', ['limit' => 10, 'starting_after' => 'evt_1']), 'GET', '/v1/payments/pay_1/timeline?limit=10&starting_after=evt_1', null, MockHttpClient::ok(['entries' => [Fixtures::get('timelineEntry')], 'has_more' => false]), 'object'];
        yield 'payments.lookupCard' => [static fn (HsrcpayClient $c) => $c->payments->lookupCard(['bin' => '42424242', 'amount' => 2500, 'currency' => 'TRY', 'drivers' => ['stripe'], 'account_id' => 'acc_1']), 'POST', '/v1/payments/card_lookup?account_id=acc_1', ['bin' => '42424242', 'amount' => 2500, 'currency' => 'TRY', 'drivers' => ['stripe']], $one('cardLookup'), 'object'];

        // Wallets
        yield 'payments.refund (to a wallet)' => [static fn (HsrcpayClient $c) => $c->payments->refund('pay_1', ['amount' => 500, 'refund_to' => 'wallet', 'wallet_id' => 'wal_1']), 'POST', '/v1/payments/pay_1/refund', ['amount' => 500, 'refund_to' => 'wallet', 'wallet_id' => 'wal_1'], $one('payment'), 'object'];
        yield 'payments.applyWallet' => [static fn (HsrcpayClient $c) => $c->payments->applyWallet('pay_1', ['wallet_id' => 'wal_1', 'confirm' => true]), 'POST', '/v1/payments/pay_1/wallet', ['wallet_id' => 'wal_1', 'confirm' => true], $one('payment'), 'object'];
        yield 'payments.removeWallet' => [static fn (HsrcpayClient $c) => $c->payments->removeWallet('pay_1'), 'DELETE', '/v1/payments/pay_1/wallet', null, $one('payment'), 'object'];
        yield 'invoices.pay' => [static fn (HsrcpayClient $c) => $c->invoices->pay('in_1', ['wallet_id' => 'wal_1', 'account_id' => 'acc_1']), 'POST', '/v1/invoices/in_1/pay?account_id=acc_1', ['wallet_id' => 'wal_1'], MockHttpClient::ok(['invoice' => Fixtures::get('invoice'), 'charged' => true, 'payment_id' => 'pay_1', 'failure_code' => null]), 'object'];
        yield 'wallets.create' => [static fn (HsrcpayClient $c) => $c->wallets->create(['currency' => 'TRY', 'customer_id' => 'cus_1', 'account_id' => 'acc_1']), 'POST', '/v1/wallets?account_id=acc_1', ['currency' => 'TRY', 'customer_id' => 'cus_1'], $one('customerWallet'), 'object'];
        yield 'wallets.retrieve' => [static fn (HsrcpayClient $c) => $c->wallets->retrieve('wal_1'), 'GET', '/v1/wallets/wal_1', null, $one('customerWallet'), 'object'];
        yield 'wallets.list' => [static fn (HsrcpayClient $c) => $c->wallets->list(['status' => 'active', 'include_archived' => true]), 'GET', '/v1/wallets?status=active&include_archived=true', null, $page('customerWallet'), 'page'];
        yield 'wallets.update' => [static fn (HsrcpayClient $c) => $c->wallets->update('wal_1', ['customer_id' => null]), 'PATCH', '/v1/wallets/wal_1', ['customer_id' => null], $one('customerWallet'), 'object'];
        yield 'wallets.freeze' => [static fn (HsrcpayClient $c) => $c->wallets->freeze('wal_1'), 'POST', '/v1/wallets/wal_1/freeze', [], $one('customerWallet'), 'object'];
        yield 'wallets.unfreeze' => [static fn (HsrcpayClient $c) => $c->wallets->unfreeze('wal_1'), 'POST', '/v1/wallets/wal_1/unfreeze', [], $one('customerWallet'), 'object'];
        yield 'wallets.archive' => [static fn (HsrcpayClient $c) => $c->wallets->archive('wal_1'), 'POST', '/v1/wallets/wal_1/archive', [], $one('customerWallet'), 'object'];
        yield 'wallets.credit' => [static fn (HsrcpayClient $c) => $c->wallets->credit('wal_1', ['amount' => 5000, 'idempotency_key' => 'k1', 'grant' => ['kind' => 'promotion']]), 'POST', '/v1/wallets/wal_1/credit', ['amount' => 5000, 'idempotency_key' => 'k1', 'grant' => ['kind' => 'promotion']], $one('walletTransaction'), 'object'];
        yield 'wallets.debit' => [static fn (HsrcpayClient $c) => $c->wallets->debit('wal_1', ['amount' => 5000, 'idempotency_key' => 'k1']), 'POST', '/v1/wallets/wal_1/debit', ['amount' => 5000, 'idempotency_key' => 'k1'], $one('walletTransaction'), 'object'];
        yield 'wallets.redeem' => [static fn (HsrcpayClient $c) => $c->wallets->redeem('wal_1', ['code' => 'ABCD']), 'POST', '/v1/wallets/wal_1/redeem', ['code' => 'ABCD'], $one('walletTransaction'), 'object'];
        yield 'wallets.transferCredits' => [static fn (HsrcpayClient $c) => $c->wallets->transferCredits('wal_1', ['amount' => 5000, 'idempotency_key' => 'k1']), 'POST', '/v1/wallets/wal_1/transfer-credits', ['amount' => 5000, 'idempotency_key' => 'k1'], $one('walletTransaction'), 'object'];
        yield 'wallets.statement' => [static fn (HsrcpayClient $c) => $c->wallets->statement('wal_1', ['from' => '2026-01-01', 'to' => '2026-02-01']), 'GET', '/v1/wallets/wal_1/statement?from=2026-01-01&to=2026-02-01', null, $one('walletStatement'), 'object'];
        yield 'wallets.transactions.list' => [static fn (HsrcpayClient $c) => $c->wallets->transactions->list('wal_1', ['limit' => 5]), 'GET', '/v1/wallets/wal_1/transactions?limit=5', null, $page('walletTransaction'), 'page'];
        yield 'wallets.transactions.reverse' => [static fn (HsrcpayClient $c) => $c->wallets->transactions->reverse('wal_1', 'wtx_1', ['idempotency_key' => 'k2']), 'POST', '/v1/wallets/wal_1/transactions/wtx_1/reverse', ['idempotency_key' => 'k2'], $one('walletTransaction'), 'object'];
        yield 'wallets.grants.list' => [static fn (HsrcpayClient $c) => $c->wallets->grants->list('wal_1'), 'GET', '/v1/wallets/wal_1/grants', null, $many('walletGrant'), 'list'];
        yield 'wallets.holds.create' => [static fn (HsrcpayClient $c) => $c->wallets->holds->create('wal_1', ['amount' => 5000, 'idempotency_key' => 'k1']), 'POST', '/v1/wallets/wal_1/holds', ['amount' => 5000, 'idempotency_key' => 'k1'], $one('walletHold'), 'object'];
        yield 'wallets.holds.retrieve' => [static fn (HsrcpayClient $c) => $c->wallets->holds->retrieve('wal_1', 'wh_1'), 'GET', '/v1/wallets/wal_1/holds/wh_1', null, $one('walletHold'), 'object'];
        yield 'wallets.holds.list' => [static fn (HsrcpayClient $c) => $c->wallets->holds->list('wal_1', ['status' => 'open']), 'GET', '/v1/wallets/wal_1/holds?status=open', null, $page('walletHold'), 'page'];
        yield 'wallets.holds.capture' => [static fn (HsrcpayClient $c) => $c->wallets->holds->capture('wal_1', 'wh_1'), 'POST', '/v1/wallets/wal_1/holds/wh_1/capture', [], $one('walletHold'), 'object'];
        yield 'wallets.holds.release' => [static fn (HsrcpayClient $c) => $c->wallets->holds->release('wal_1', 'wh_1'), 'POST', '/v1/wallets/wal_1/holds/wh_1/release', [], $one('walletHold'), 'object'];
        yield 'wallets.autoTopUp.retrieve' => [static fn (HsrcpayClient $c) => $c->wallets->autoTopUp->retrieve('wal_1'), 'GET', '/v1/wallets/wal_1/auto-top-up', null, $one('walletAutoTopUp'), 'object'];
        yield 'wallets.autoTopUp.update' => [static fn (HsrcpayClient $c) => $c->wallets->autoTopUp->update('wal_1', ['payment_method_id' => 'pm_1', 'threshold' => 1000, 'amount' => 5000]), 'PUT', '/v1/wallets/wal_1/auto-top-up', ['payment_method_id' => 'pm_1', 'threshold' => 1000, 'amount' => 5000], $one('walletAutoTopUp'), 'object'];
        yield 'wallets.autoTopUp.delete' => [static fn (HsrcpayClient $c) => $c->wallets->autoTopUp->delete('wal_1'), 'DELETE', '/v1/wallets/wal_1/auto-top-up', null, $one('walletAutoTopUp'), 'object'];
        yield 'walletGiftCodes.create' => [static fn (HsrcpayClient $c) => $c->walletGiftCodes->create(['currency' => 'TRY', 'amount' => 10000, 'account_id' => 'acc_1']), 'POST', '/v1/wallet-gift-codes?account_id=acc_1', ['currency' => 'TRY', 'amount' => 10000], $one('walletGiftCode'), 'object'];
        yield 'walletGiftCodes.list' => [static fn (HsrcpayClient $c) => $c->walletGiftCodes->list(['status' => 'active']), 'GET', '/v1/wallet-gift-codes?status=active', null, $page('walletGiftCode'), 'page'];
        yield 'walletGiftCodes.disable' => [static fn (HsrcpayClient $c) => $c->walletGiftCodes->disable('gc_1'), 'POST', '/v1/wallet-gift-codes/gc_1/disable', [], $one('walletGiftCode'), 'object'];

        yield 'charges.retrieve' => [static fn (HsrcpayClient $c) => $c->charges->retrieve('ch_1'), 'GET', '/v1/charges/ch_1', null, $one('charge'), 'object'];
        yield 'charges.list' => [static fn (HsrcpayClient $c) => $c->charges->list(['account_id' => 'acc_1', 'limit' => 5]), 'GET', '/v1/charges?account_id=acc_1&limit=5', null, $page('charge'), 'page'];
        yield 'refunds.retrieve' => [static fn (HsrcpayClient $c) => $c->refunds->retrieve('re_1'), 'GET', '/v1/refunds/re_1', null, $one('refund'), 'object'];
        yield 'refunds.list' => [static fn (HsrcpayClient $c) => $c->refunds->list(['charge_id' => 'ch_1']), 'GET', '/v1/refunds?charge_id=ch_1', null, $page('refund'), 'page'];
        yield 'disputes.list' => [static fn (HsrcpayClient $c) => $c->disputes->list(['status' => 'needs_response']), 'GET', '/v1/disputes?status=needs_response', null, $page('dispute'), 'page'];
        yield 'disputes.retrieve' => [static fn (HsrcpayClient $c) => $c->disputes->retrieve('dp_1', ['account_id' => 'acc_1']), 'GET', '/v1/disputes/dp_1?account_id=acc_1', null, $one('dispute'), 'object'];
        yield 'disputes.update' => [static fn (HsrcpayClient $c) => $c->disputes->update('dp_1', ['account_id' => 'acc_1', 'submit' => true]), 'PATCH', '/v1/disputes/dp_1?account_id=acc_1', ['submit' => true], $one('dispute'), 'object'];
        yield 'disputes.accept' => [static fn (HsrcpayClient $c) => $c->disputes->accept('dp_1'), 'POST', '/v1/disputes/dp_1/accept', null, $one('dispute'), 'object'];
        yield 'disputes.createTest' => [static fn (HsrcpayClient $c) => $c->disputes->createTest(['payment_id' => 'pay_1']), 'POST', '/v1/disputes', ['payment_id' => 'pay_1'], $one('dispute'), 'object'];
        yield 'disputes.closeTest' => [static fn (HsrcpayClient $c) => $c->disputes->closeTest('dp_1', ['outcome' => 'won']), 'POST', '/v1/disputes/dp_1/close', ['outcome' => 'won'], $one('dispute'), 'object'];
        yield 'transactions.retrieve' => [static fn (HsrcpayClient $c) => $c->transactions->retrieve('pay_1'), 'GET', '/v1/transactions/pay_1', null, $one('transaction'), 'object'];
        yield 'routingPlans.list' => [static fn (HsrcpayClient $c) => $c->routingPlans->list(['include_charges' => true]), 'GET', '/v1/routing-plans?include_charges=true', null, $page('routingPlan'), 'page'];
        yield 'routingPlans.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPlans->retrieve('rp_1'), 'GET', '/v1/routing-plans/rp_1', null, $one('routingPlan'), 'object'];
        yield 'routingPolicy.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPolicy->retrieve(), 'GET', '/v1/routing-policy', null, $one('routingPolicy'), 'object'];
        yield 'routingPolicy.disable' => [static fn (HsrcpayClient $c) => $c->routingPolicy->disable(), 'DELETE', '/v1/routing-policy', null, $one('disabledRoutingPolicy'), 'object'];
        yield 'routingPolicy.simulate' => [static fn (HsrcpayClient $c) => $c->routingPolicy->simulate(['source' => 'active', 'sample' => ['amount_minor' => 1000, 'currency' => 'TRY', 'method' => ['kind' => 'card']]]), 'POST', '/v1/routing-policy/simulate', ['source' => 'active', 'sample' => ['amount_minor' => 1000, 'currency' => 'TRY', 'method' => ['kind' => 'card']]], $one('routingSimulation'), 'object'];
        yield 'routingPolicy.versions.list' => [static fn (HsrcpayClient $c) => $c->routingPolicy->versions->list(), 'GET', '/v1/routing-policy/versions', null, $page('routingPolicyVersion'), 'page'];
        yield 'routingPolicy.versions.retrieve' => [static fn (HsrcpayClient $c) => $c->routingPolicy->versions->retrieve('rpv_1'), 'GET', '/v1/routing-policy/versions/rpv_1', null, $one('routingPolicy'), 'object'];
        yield 'paymentMethods.create' => [static fn (HsrcpayClient $c) => $c->paymentMethods->create(['kind' => 'wallet', 'customer_id' => 'cus_1', 'brand' => 'paypal']), 'POST', '/v1/payment-methods', ['kind' => 'wallet', 'customer_id' => 'cus_1', 'brand' => 'paypal'], $one('walletPaymentMethod'), 'object'];
        yield 'paymentMethods.list' => [static fn (HsrcpayClient $c) => $c->paymentMethods->list(['customer_id' => 'cus_1']), 'GET', '/v1/payment-methods?customer_id=cus_1', null, $page('paymentMethod'), 'page'];
        yield 'paymentMethods.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentMethods->retrieve('pm_1'), 'GET', '/v1/payment-methods/pm_1', null, $one('cardPaymentMethod'), 'object'];
        yield 'paymentMethods.delete' => [static fn (HsrcpayClient $c) => $c->paymentMethods->delete('pm_1'), 'DELETE', '/v1/payment-methods/pm_1', null, MockHttpClient::noContent(), 'null'];
        yield 'paymentMethods.attach' => [static fn (HsrcpayClient $c) => $c->paymentMethods->attach('pm_1', ['customer_id' => 'cus_1']), 'POST', '/v1/payment-methods/pm_1/attach', ['customer_id' => 'cus_1'], $one('paymentMethod'), 'object'];
        yield 'paymentMethods.detach' => [static fn (HsrcpayClient $c) => $c->paymentMethods->detach('pm_1'), 'POST', '/v1/payment-methods/pm_1/detach', [], $one('paymentMethod'), 'object'];
        yield 'paymentProviders.list' => [static fn (HsrcpayClient $c) => $c->paymentProviders->list(['sandbox_mode' => 'false']), 'GET', '/v1/payment-providers?sandbox_mode=false', null, $page('paymentProvider'), 'page'];
        yield 'paymentProviders.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentProviders->retrieve('stripe', ['sandbox_mode' => 'true']), 'GET', '/v1/payment-providers/stripe?sandbox_mode=true', null, $one('paymentProvider'), 'object'];
        yield 'paymentProviderConfigs.list' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->list(), 'GET', '/v1/payment-provider-configs', null, $page('providerConfig'), 'page'];
        yield 'paymentProviderConfigs.create' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->create(['account_id' => 'acc_1', 'provider_identifier' => 'stripe', 'credentials' => ['secret_key' => 'x'], 'allowed_capabilities' => [['kind' => 'card']], 'name' => 'Stripe']), 'POST', '/v1/payment-provider-configs?account_id=acc_1', ['provider_identifier' => 'stripe', 'credentials' => ['secret_key' => 'x'], 'allowed_capabilities' => [['kind' => 'card']], 'name' => 'Stripe'], $one('providerConfig'), 'object'];
        yield 'paymentProviderConfigs.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->retrieve('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1', null, $one('providerConfig'), 'object'];
        yield 'paymentProviderConfigs.update' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->update('ppc_1', ['name' => 'Main']), 'PUT', '/v1/payment-provider-configs/ppc_1', ['name' => 'Main'], $one('providerConfig'), 'object'];
        yield 'paymentProviderConfigs.delete' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->delete('ppc_1'), 'DELETE', '/v1/payment-provider-configs/ppc_1', null, MockHttpClient::ok(true), 'bool'];
        yield 'paymentProviderConfigs.routing' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->routing('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/routing', null, $one('configRouting'), 'object'];
        yield 'paymentProviderConfigs.feeRules.list' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->list('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/fee-rules', null, $many('feeRuleView'), 'list'];
        yield 'paymentProviderConfigs.feeRules.create' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->create('ppc_1', ['percent_bps' => 250, 'fixed_minor' => 30, 'fixed_currency' => 'TRY']), 'POST', '/v1/payment-provider-configs/ppc_1/fee-rules', ['percent_bps' => 250, 'fixed_minor' => 30, 'fixed_currency' => 'TRY'], $one('feeRuleView'), 'object'];
        yield 'paymentProviderConfigs.feeRules.update' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->update('ppc_1', 'fr_1', ['percent_bps' => 200]), 'PUT', '/v1/payment-provider-configs/ppc_1/fee-rules/fr_1', ['percent_bps' => 200], $one('feeRuleView'), 'object'];
        yield 'paymentProviderConfigs.feeRules.delete' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->delete('ppc_1', 'fr_1'), 'DELETE', '/v1/payment-provider-configs/ppc_1/fee-rules/fr_1', null, MockHttpClient::ok(true), 'bool'];
        yield 'paymentProviderConfigs.feeRules.options' => [static fn (HsrcpayClient $c) => $c->paymentProviderConfigs->feeRules->options('ppc_1'), 'GET', '/v1/payment-provider-configs/ppc_1/fee-rules/options', null, $one('feeRuleOptions'), 'object'];

        // Customers and catalog
        yield 'customers.create' => [static fn (HsrcpayClient $c) => $c->customers->create(['name' => 'Ada', 'account_id' => 'acc_1']), 'POST', '/v1/customers?account_id=acc_1', ['name' => 'Ada'], $one('customer'), 'object'];
        yield 'customers.retrieve' => [static fn (HsrcpayClient $c) => $c->customers->retrieve('cus_1'), 'GET', '/v1/customers/cus_1', null, $one('customer'), 'object'];
        yield 'customers.list' => [static fn (HsrcpayClient $c) => $c->customers->list(['external_reference' => 'ext 1']), 'GET', '/v1/customers?external_reference=ext%201', null, $page('customer'), 'page'];
        yield 'customers.list (false filters)' => [static fn (HsrcpayClient $c) => $c->customers->list(['guest' => 'false', 'has_active_subscription' => 'true', 'include_stats' => false]), 'GET', '/v1/customers?guest=false&has_active_subscription=true&include_stats=false', null, $page('customer'), 'page'];
        yield 'customers.update (null clears)' => [static fn (HsrcpayClient $c) => $c->customers->update('cus_1', ['name' => null, 'phone' => null, 'country' => null]), 'PATCH', '/v1/customers/cus_1', ['name' => null, 'phone' => null, 'country' => null], $one('customer'), 'object'];
        yield 'customers.update' => [static fn (HsrcpayClient $c) => $c->customers->update('cus_1', ['email' => 'ada@example.com']), 'PATCH', '/v1/customers/cus_1', ['email' => 'ada@example.com'], $one('customer'), 'object'];
        yield 'customers.delete' => [static fn (HsrcpayClient $c) => $c->customers->delete('cus_1'), 'DELETE', '/v1/customers/cus_1', null, MockHttpClient::noContent(), 'null'];
        yield 'customers.addresses.create' => [static fn (HsrcpayClient $c) => $c->customers->addresses->create('cus_1', ['type' => 'BILLING', 'is_default' => true, 'country' => 'TR']), 'POST', '/v1/customers/cus_1/addresses', ['type' => 'BILLING', 'is_default' => true, 'country' => 'TR'], $one('address'), 'object'];
        yield 'customers.addresses.update' => [static fn (HsrcpayClient $c) => $c->customers->addresses->update('cus_1', 'adr_1', ['city' => 'Izmir']), 'PATCH', '/v1/customers/cus_1/addresses/adr_1', ['city' => 'Izmir'], $one('address'), 'object'];
        yield 'customers.addresses.markPrimary' => [static fn (HsrcpayClient $c) => $c->customers->addresses->markPrimary('cus_1', 'adr_1'), 'POST', '/v1/customers/cus_1/addresses/adr_1/mark-primary', [], $one('address'), 'object'];
        yield 'customers.addresses.delete' => [static fn (HsrcpayClient $c) => $c->customers->addresses->delete('cus_1', 'adr_1'), 'DELETE', '/v1/customers/cus_1/addresses/adr_1', null, MockHttpClient::noContent(), 'null'];
        yield 'customers.credits.balance' => [static fn (HsrcpayClient $c) => $c->customers->credits->balance('cus_1', ['currency' => 'USD']), 'GET', '/v1/customers/cus_1/credits/balance?currency=USD', null, $many('customerCreditBalance'), 'list'];
        yield 'customers.credits.transactions' => [static fn (HsrcpayClient $c) => $c->customers->credits->transactions('cus_1', ['type' => 'ISSUE']), 'GET', '/v1/customers/cus_1/credits/transactions?type=ISSUE', null, $page('customerCreditTransaction'), 'page'];
        yield 'customers.credits.issue' => [static fn (HsrcpayClient $c) => $c->customers->credits->issue('cus_1', ['amount' => 500, 'currency' => 'USD', 'reason' => 'MANUAL']), 'POST', '/v1/customers/cus_1/credits/issue', ['amount' => 500, 'currency' => 'USD', 'reason' => 'MANUAL'], $one('customerCreditTransaction'), 'object'];
        yield 'customers.credits.apply' => [static fn (HsrcpayClient $c) => $c->customers->credits->apply('cus_1', ['invoice_id' => 'in_1']), 'POST', '/v1/customers/cus_1/credits/apply', ['invoice_id' => 'in_1'], $one('customerCreditTransaction'), 'object'];
        yield 'customers.credits.adjust' => [static fn (HsrcpayClient $c) => $c->customers->credits->adjust('cus_1', ['amount' => -100, 'currency' => 'USD', 'reason' => 'MANUAL']), 'POST', '/v1/customers/cus_1/credits/adjust', ['amount' => -100, 'currency' => 'USD', 'reason' => 'MANUAL'], $one('customerCreditTransaction'), 'object'];
        yield 'customers.entitlements.active' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->active('cus_1'), 'GET', '/v1/customers/cus_1/active-entitlements', null, $many('resolvedEntitlement'), 'list'];
        yield 'customers.entitlements.grants.list' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->list('cus_1'), 'GET', '/v1/customers/cus_1/entitlement-grants', null, $page('grant'), 'page'];
        yield 'customers.entitlements.grants.create' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->create('cus_1', ['feature_id' => 'feat_1', 'value' => ['type' => 'capacity', 'limit' => 5]]), 'POST', '/v1/customers/cus_1/entitlement-grants', ['feature_id' => 'feat_1', 'value' => ['type' => 'capacity', 'limit' => 5]], $one('grant'), 'object'];
        yield 'customers.entitlements.grants.revoke' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->grants->revoke('cus_1', 'gr_1'), 'DELETE', '/v1/customers/cus_1/entitlement-grants/gr_1', null, $one('grant'), 'object'];
        yield 'customers.entitlements.creditLedger.list' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->creditLedger->list('cus_1', ['feature' => 'api_calls']), 'GET', '/v1/customers/cus_1/credit-ledger?feature=api_calls', null, $page('creditLedgerEntry'), 'page'];
        yield 'customers.entitlements.creditLedger.adjust' => [static fn (HsrcpayClient $c) => $c->customers->entitlements->creditLedger->adjust('cus_1', ['feature' => 'api_calls', 'amount' => '10', 'reason' => 'bonus', 'idempotency_key' => 'adj_1', 'account_id' => 'acc_1']), 'POST', '/v1/customers/cus_1/credit-ledger/adjustments?account_id=acc_1', ['feature' => 'api_calls', 'amount' => '10', 'reason' => 'bonus', 'idempotency_key' => 'adj_1'], $one('creditAdjustment'), 'object'];
        yield 'entitlements.check' => [static fn (HsrcpayClient $c) => $c->entitlements->check(['customer_id' => 'cus_1', 'lookup_key' => 'seats']), 'POST', '/v1/entitlements/check', ['customer_id' => 'cus_1', 'lookup_key' => 'seats'], $one('checkAllowed'), 'object'];
        yield 'products.create' => [static fn (HsrcpayClient $c) => $c->products->create(['name' => 'Pro', 'account_id' => 'acc_1']), 'POST', '/v1/products', ['name' => 'Pro', 'account_id' => 'acc_1'], $one('product'), 'object'];
        yield 'products.retrieve' => [static fn (HsrcpayClient $c) => $c->products->retrieve('prod_1'), 'GET', '/v1/products/prod_1', null, $one('product'), 'object'];
        yield 'products.usage' => [static fn (HsrcpayClient $c) => $c->products->usage('prod_1'), 'GET', '/v1/products/prod_1/usage', null, $one('productUsage'), 'object'];
        yield 'products.list' => [static fn (HsrcpayClient $c) => $c->products->list(['status' => 'active']), 'GET', '/v1/products?status=active', null, $page('product'), 'page'];
        yield 'products.update' => [static fn (HsrcpayClient $c) => $c->products->update('prod_1', ['name' => 'Pro 2']), 'PUT', '/v1/products/prod_1', ['name' => 'Pro 2'], $one('product'), 'object'];
        yield 'products.updateStatus' => [static fn (HsrcpayClient $c) => $c->products->updateStatus('prod_1', ['status' => 'archived']), 'POST', '/v1/products/prod_1/status', ['status' => 'archived'], $one('product'), 'object'];
        yield 'products.delete' => [static fn (HsrcpayClient $c) => $c->products->delete('prod_1'), 'DELETE', '/v1/products/prod_1', null, MockHttpClient::ok(['success' => true]), 'object'];
        yield 'products.prices.list' => [static fn (HsrcpayClient $c) => $c->products->prices->list('prod_1'), 'GET', '/v1/products/prod_1/prices', null, $page('price'), 'page'];
        yield 'products.prices.create' => [static fn (HsrcpayClient $c) => $c->products->prices->create('prod_1', ['type' => 'one_time', 'currencies' => [['currency' => 'USD', 'amount' => 999]]]), 'POST', '/v1/products/prod_1/prices', ['type' => 'one_time', 'currencies' => [['currency' => 'USD', 'amount' => 999]]], $one('price'), 'object'];
        yield 'products.prices.retrieve' => [static fn (HsrcpayClient $c) => $c->products->prices->retrieve('prod_1', 'price_1'), 'GET', '/v1/products/prod_1/prices/price_1', null, $one('price'), 'object'];
        yield 'products.prices.update' => [static fn (HsrcpayClient $c) => $c->products->prices->update('prod_1', 'price_1', ['name' => 'Monthly']), 'PUT', '/v1/products/prod_1/prices/price_1', ['name' => 'Monthly'], $one('price'), 'object'];
        yield 'products.prices.updateStatus' => [static fn (HsrcpayClient $c) => $c->products->prices->updateStatus('prod_1', 'price_1', ['status' => 'inactive']), 'POST', '/v1/products/prod_1/prices/price_1/status', ['status' => 'inactive'], $one('price'), 'object'];
        yield 'products.features.list' => [static fn (HsrcpayClient $c) => $c->products->features->list('prod_1'), 'GET', '/v1/products/prod_1/features', null, $many('productFeature'), 'list'];
        yield 'products.features.set' => [static fn (HsrcpayClient $c) => $c->products->features->set('prod_1', 'feat_1', ['value' => ['type' => 'boolean'], 'account_id' => 'acc_1']), 'PUT', '/v1/products/prod_1/features/feat_1?account_id=acc_1', ['value' => ['type' => 'boolean']], $one('productFeature'), 'object'];
        yield 'products.features.remove' => [static fn (HsrcpayClient $c) => $c->products->features->remove('prod_1', 'feat_1', ['price_id' => 'price_1']), 'DELETE', '/v1/products/prod_1/features/feat_1?price_id=price_1', null, MockHttpClient::noContent(), 'null'];
        yield 'prices.list' => [static fn (HsrcpayClient $c) => $c->prices->list(['lookup_keys' => ['pro_monthly', 'pro_yearly']]), 'GET', '/v1/prices?lookup_keys=pro_monthly&lookup_keys=pro_yearly', null, $page('price'), 'page'];
        yield 'prices.retrieve' => [static fn (HsrcpayClient $c) => $c->prices->retrieve('price_1'), 'GET', '/v1/prices/price_1', null, $one('price'), 'object'];
        yield 'checkoutSessions.create' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->create(['amount' => 1500, 'currency' => 'TRY', 'account_id' => 'acc_1']), 'POST', '/v1/checkout-sessions?account_id=acc_1', ['amount' => 1500, 'currency' => 'TRY'], $one('checkoutSession'), 'object'];
        yield 'checkoutSessions.retrieve' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->retrieve('cs_1'), 'GET', '/v1/checkout-sessions/cs_1', null, $one('checkoutSession'), 'object'];
        yield 'checkoutSessions.list' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->list(), 'GET', '/v1/checkout-sessions', null, $page('checkoutSession'), 'page'];
        yield 'checkoutSessions.update' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->update('cs_1', ['metadata' => ['order' => '42']]), 'PUT', '/v1/checkout-sessions/cs_1', ['metadata' => ['order' => '42']], $one('checkoutSession'), 'object'];
        yield 'checkoutSessions.expire' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->expire('cs_1'), 'POST', '/v1/checkout-sessions/cs_1/expire', null, $one('checkoutSession'), 'object'];
        yield 'checkoutSessions.search' => [static fn (HsrcpayClient $c) => $c->checkoutSessions->search(['q' => 'order', 'account_id' => 'acc_1']), 'GET', '/v1/checkout-sessions/search?q=order&account_id=acc_1', null, $many('checkoutSession'), 'list'];
        yield 'paymentLinks.create' => [static fn (HsrcpayClient $c) => $c->paymentLinks->create(['name' => 'Donate', 'amount_mode' => 'CUSTOMER_INPUT', 'currency' => 'USD', 'account_id' => 'acc_1']), 'POST', '/v1/payment-links?account_id=acc_1', ['name' => 'Donate', 'amount_mode' => 'CUSTOMER_INPUT', 'currency' => 'USD'], $one('paymentLink'), 'object'];
        yield 'paymentLinks.retrieve' => [static fn (HsrcpayClient $c) => $c->paymentLinks->retrieve('pl_1'), 'GET', '/v1/payment-links/pl_1', null, $one('paymentLink'), 'object'];
        yield 'paymentLinks.list' => [static fn (HsrcpayClient $c) => $c->paymentLinks->list(), 'GET', '/v1/payment-links', null, $page('paymentLink'), 'page'];
        yield 'paymentLinks.update (null removes a limit)' => [static fn (HsrcpayClient $c) => $c->paymentLinks->update('pl_1', ['customer_input_min' => '100', 'customer_input_max' => null]), 'PATCH', '/v1/payment-links/pl_1', ['customer_input_min' => '100', 'customer_input_max' => null], $one('paymentLink'), 'object'];
        yield 'paymentLinks.update' => [static fn (HsrcpayClient $c) => $c->paymentLinks->update('pl_1', ['name' => 'Tip']), 'PATCH', '/v1/payment-links/pl_1', ['name' => 'Tip'], $one('paymentLink'), 'object'];
        yield 'paymentLinks.archive' => [static fn (HsrcpayClient $c) => $c->paymentLinks->archive('pl_1'), 'POST', '/v1/payment-links/pl_1/archive', null, $one('paymentLink'), 'object'];
        yield 'paymentLinks.open' => [static fn (HsrcpayClient $c) => $c->paymentLinks->open('pl_1', ['checkout_base_url' => 'https://pay.test']), 'POST', '/v1/payment-links/pl_1/open', ['checkout_base_url' => 'https://pay.test'], MockHttpClient::ok(['checkout_session' => Fixtures::get('checkoutSession'), 'redirect_url' => 'https://pay.test/tok_1']), 'object'];
        yield 'paymentLinks.stats' => [static fn (HsrcpayClient $c) => $c->paymentLinks->stats('pl_1'), 'GET', '/v1/payment-links/pl_1/stats', null, $one('paymentLinkStats'), 'object'];

        // Billing
        yield 'subscriptions.create' => [static fn (HsrcpayClient $c) => $c->subscriptions->create(['customer_id' => 'cus_1', 'currency' => 'USD', 'items' => [['price_id' => 'price_1']], 'account_id' => 'acc_1']), 'POST', '/v1/subscriptions?account_id=acc_1', ['customer_id' => 'cus_1', 'currency' => 'USD', 'items' => [['price_id' => 'price_1']]], $one('subscription'), 'object'];
        yield 'subscriptions.list' => [static fn (HsrcpayClient $c) => $c->subscriptions->list(['customer_id' => 'cus_1']), 'GET', '/v1/subscriptions?customer_id=cus_1', null, $page('subscription'), 'page'];
        yield 'subscriptions.retrieve' => [static fn (HsrcpayClient $c) => $c->subscriptions->retrieve('sub_1'), 'GET', '/v1/subscriptions/sub_1', null, $one('subscription'), 'object'];
        yield 'subscriptions.update' => [static fn (HsrcpayClient $c) => $c->subscriptions->update('sub_1', ['subscription' => ['days_until_due' => 7]]), 'PATCH', '/v1/subscriptions/sub_1', ['subscription' => ['days_until_due' => 7]], $one('subscription'), 'object'];
        yield 'subscriptions.cancel' => [static fn (HsrcpayClient $c) => $c->subscriptions->cancel('sub_1', ['cancel' => ['cancel_at_period_end' => true]]), 'POST', '/v1/subscriptions/sub_1/cancel', ['cancel' => ['cancel_at_period_end' => true]], $one('subscription'), 'object'];
        yield 'subscriptions.cancel (defaults)' => [static fn (HsrcpayClient $c) => $c->subscriptions->cancel('sub_1', ['cancel' => []]), 'POST', '/v1/subscriptions/sub_1/cancel', ['cancel' => []], $one('subscription'), 'object'];
        yield 'subscriptions.resume' => [static fn (HsrcpayClient $c) => $c->subscriptions->resume('sub_1'), 'POST', '/v1/subscriptions/sub_1/resume', null, $one('subscription'), 'object'];
        yield 'subscriptions.changes.list' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->list('sub_1'), 'GET', '/v1/subscriptions/sub_1/changes', null, $many('subscriptionChange'), 'list'];
        yield 'subscriptions.changes.schedule' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->schedule('sub_1', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2']), 'POST', '/v1/subscriptions/sub_1/changes', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2'], $one('subscriptionChange'), 'object'];
        yield 'subscriptions.changes.preview' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->preview('sub_1', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2']), 'POST', '/v1/subscriptions/sub_1/changes/preview', ['change_type' => 'replace_item', 'item_id' => 'si_1', 'price_id' => 'price_2'], $one('subscriptionChangePreview'), 'object'];
        yield 'subscriptions.changes.cancel' => [static fn (HsrcpayClient $c) => $c->subscriptions->changes->cancel('sub_1', 'chg_1'), 'POST', '/v1/subscriptions/sub_1/changes/chg_1/cancel', [], $one('subscriptionChange'), 'object'];
        yield 'invoices.create' => [static fn (HsrcpayClient $c) => $c->invoices->create(['customer_id' => 'cus_1', 'currency' => 'USD', 'account_id' => 'acc_1']), 'POST', '/v1/invoices?account_id=acc_1', ['customer_id' => 'cus_1', 'currency' => 'USD'], $one('invoice'), 'object'];
        yield 'invoices.list' => [static fn (HsrcpayClient $c) => $c->invoices->list(['status' => 'open']), 'GET', '/v1/invoices?status=open', null, $page('invoice'), 'page'];
        yield 'invoices.retrieve' => [static fn (HsrcpayClient $c) => $c->invoices->retrieve('in_1'), 'GET', '/v1/invoices/in_1', null, $one('invoice'), 'object'];
        yield 'invoices.update' => [static fn (HsrcpayClient $c) => $c->invoices->update('in_1', ['invoice' => ['description' => 'Thanks']]), 'PATCH', '/v1/invoices/in_1', ['invoice' => ['description' => 'Thanks']], $one('invoice'), 'object'];
        yield 'invoices.delete' => [static fn (HsrcpayClient $c) => $c->invoices->delete('in_1'), 'DELETE', '/v1/invoices/in_1', null, MockHttpClient::noContent(), 'null'];
        yield 'invoices.finalize' => [static fn (HsrcpayClient $c) => $c->invoices->finalize('in_1'), 'POST', '/v1/invoices/in_1/finalize', null, $one('invoice'), 'object'];
        yield 'invoices.markPaid' => [static fn (HsrcpayClient $c) => $c->invoices->markPaid('in_1'), 'POST', '/v1/invoices/in_1/mark-paid', null, $one('invoice'), 'object'];
        yield 'invoices.markUncollectible' => [static fn (HsrcpayClient $c) => $c->invoices->markUncollectible('in_1'), 'POST', '/v1/invoices/in_1/mark-uncollectible', null, $one('invoice'), 'object'];
        yield 'invoices.void' => [static fn (HsrcpayClient $c) => $c->invoices->void('in_1'), 'POST', '/v1/invoices/in_1/void', null, $one('invoice'), 'object'];
        yield 'invoices.lines.add' => [static fn (HsrcpayClient $c) => $c->invoices->lines->add('in_1', ['type' => 'custom', 'description' => 'Setup', 'amount' => 1000, 'currency' => 'USD']), 'POST', '/v1/invoices/in_1/lines', ['type' => 'custom', 'description' => 'Setup', 'amount' => 1000, 'currency' => 'USD'], $one('invoiceLine'), 'object'];
        yield 'invoices.lines.update' => [static fn (HsrcpayClient $c) => $c->invoices->lines->update('in_1', 'il_1', ['line' => ['quantity' => 2]]), 'PATCH', '/v1/invoices/in_1/lines/il_1', ['line' => ['quantity' => 2]], $one('invoiceLine'), 'object'];
        yield 'invoices.lines.remove' => [static fn (HsrcpayClient $c) => $c->invoices->lines->remove('in_1', 'il_1'), 'DELETE', '/v1/invoices/in_1/lines/il_1', null, MockHttpClient::noContent(), 'null'];
        yield 'billingSettings.retrieve' => [static fn (HsrcpayClient $c) => $c->billingSettings->retrieve(['account_id' => 'acc_1']), 'GET', '/v1/billing/settings?account_id=acc_1', null, $one('billingSettings'), 'object'];
        yield 'billingSettings.update' => [static fn (HsrcpayClient $c) => $c->billingSettings->update(['dunning' => ['retry_schedule_days' => [1, 3]], 'account_id' => 'acc_1']), 'PATCH', '/v1/billing/settings?account_id=acc_1', ['dunning' => ['retry_schedule_days' => [1, 3]]], $one('billingSettings'), 'object'];
        yield 'features.create' => [static fn (HsrcpayClient $c) => $c->features->create(['lookup_key' => 'seats', 'name' => 'Seats', 'type' => 'capacity']), 'POST', '/v1/features', ['lookup_key' => 'seats', 'name' => 'Seats', 'type' => 'capacity'], $one('feature'), 'object'];
        yield 'features.list' => [static fn (HsrcpayClient $c) => $c->features->list(['status' => 'archived']), 'GET', '/v1/features?status=archived', null, $page('feature'), 'page'];
        yield 'features.retrieve' => [static fn (HsrcpayClient $c) => $c->features->retrieve('feat_1'), 'GET', '/v1/features/feat_1', null, $one('feature'), 'object'];
        yield 'features.update' => [static fn (HsrcpayClient $c) => $c->features->update('feat_1', ['name' => 'Users', 'account_id' => 'acc_1']), 'PATCH', '/v1/features/feat_1?account_id=acc_1', ['name' => 'Users'], $one('feature'), 'object'];
        yield 'features.archive' => [static fn (HsrcpayClient $c) => $c->features->archive('feat_1'), 'POST', '/v1/features/feat_1/archive', null, $one('feature'), 'object'];
        yield 'meters.create' => [static fn (HsrcpayClient $c) => $c->meters->create(['event_name' => 'api_call', 'display_name' => 'API calls', 'aggregation' => 'count']), 'POST', '/v1/billing/meters', ['event_name' => 'api_call', 'display_name' => 'API calls', 'aggregation' => 'count'], $one('meter'), 'object'];
        yield 'meters.list' => [static fn (HsrcpayClient $c) => $c->meters->list(), 'GET', '/v1/billing/meters', null, $page('meter'), 'page'];
        yield 'meters.retrieve' => [static fn (HsrcpayClient $c) => $c->meters->retrieve('mtr_1'), 'GET', '/v1/billing/meters/mtr_1', null, $one('meter'), 'object'];
        yield 'meters.update' => [static fn (HsrcpayClient $c) => $c->meters->update('mtr_1', ['display_name' => 'Calls']), 'PATCH', '/v1/billing/meters/mtr_1', ['display_name' => 'Calls'], $one('meter'), 'object'];
        yield 'meters.deactivate' => [static fn (HsrcpayClient $c) => $c->meters->deactivate('mtr_1'), 'POST', '/v1/billing/meters/mtr_1/deactivate', null, $one('meter'), 'object'];
        yield 'meters.reactivate' => [static fn (HsrcpayClient $c) => $c->meters->reactivate('mtr_1', ['account_id' => 'acc_1']), 'POST', '/v1/billing/meters/mtr_1/reactivate?account_id=acc_1', null, $one('meter'), 'object'];
        yield 'meters.eventSummaries' => [static fn (HsrcpayClient $c) => $c->meters->eventSummaries('mtr_1', ['customer_id' => 'cus_1', 'start_time' => '2026-01-01T00:00:00Z', 'end_time' => '2026-01-02T00:00:00Z']), 'GET', '/v1/billing/meters/mtr_1/event-summaries?customer_id=cus_1&start_time=2026-01-01T00%3A00%3A00Z&end_time=2026-01-02T00%3A00%3A00Z', null, $many('meterSummary'), 'list'];
        yield 'meterEvents.ingest (single)' => [static fn (HsrcpayClient $c) => $c->meterEvents->ingest(['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']], ['account_id' => 'acc_1']), 'POST', '/v1/billing/meter-events?account_id=acc_1', ['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']], $many('ingestItem'), 'list'];
        yield 'meterEvents.ingest (batch)' => [static fn (HsrcpayClient $c) => $c->meterEvents->ingest(['events' => [['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']]]]), 'POST', '/v1/billing/meter-events', ['events' => [['event_name' => 'api_call', 'timestamp' => '2026-01-01T00:00:00Z', 'payload' => ['customer_id' => 'cus_1']]]], $many('ingestItem'), 'list'];

        // Account
        yield 'account.retrieve' => [static fn (HsrcpayClient $c) => $c->account->retrieve('acc_1'), 'GET', '/v1/accounts/acc_1', null, $one('account'), 'object'];
        yield 'account.update' => [static fn (HsrcpayClient $c) => $c->account->update('acc_1', ['name' => 'Shop']), 'PUT', '/v1/accounts/acc_1', ['name' => 'Shop'], $one('accountUpdateResult'), 'object'];
        yield 'account.settings.retrieve' => [static fn (HsrcpayClient $c) => $c->account->settings->retrieve('acc_1'), 'GET', '/v1/accounts/acc_1/settings', null, $one('accountSettings'), 'object'];
        yield 'account.settings.update' => [static fn (HsrcpayClient $c) => $c->account->settings->update('acc_1', ['changes' => ['payments.capture_delay' => null]]), 'PATCH', '/v1/accounts/acc_1/settings', ['changes' => ['payments.capture_delay' => null]], $one('accountSettings'), 'object'];
        yield 'account.settings.audit' => [static fn (HsrcpayClient $c) => $c->account->settings->audit('acc_1', ['limit' => 10]), 'GET', '/v1/accounts/acc_1/settings/audit?limit=10', null, $many('settingsAuditEntry'), 'list'];
        yield 'account.activity.list' => [static fn (HsrcpayClient $c) => $c->account->activity->list('acc_1', ['actor_type' => ['USER', 'API_KEY']]), 'GET', '/v1/accounts/acc_1/activity?actor_type=USER&actor_type=API_KEY', null, $one('activityPage'), 'object'];
        yield 'account.activity.retrieve' => [static fn (HsrcpayClient $c) => $c->account->activity->retrieve('acc_1', 'evt_1'), 'GET', '/v1/accounts/acc_1/activity/evt_1', null, $one('activityEvent'), 'object'];
        yield 'account.requirements.list' => [static fn (HsrcpayClient $c) => $c->account->requirements->list('acc_1'), 'GET', '/v1/accounts/acc_1/requirements', null, $many('accountRequirementListResult'), 'list'];
        yield 'account.requirements.retrieve' => [static fn (HsrcpayClient $c) => $c->account->requirements->retrieve('acc_1', 'req_1'), 'GET', '/v1/accounts/acc_1/requirements/req_1', null, $one('accountRequirementRetrieveResult'), 'object'];
        yield 'account.requirements.submit' => [static fn (HsrcpayClient $c) => $c->account->requirements->submit('acc_1', 'req_1'), 'POST', '/v1/accounts/acc_1/requirements/req_1/submit', null, $one('accountRequirement'), 'object'];
        yield 'webhooks.list' => [static fn (HsrcpayClient $c) => $c->webhooks->list(), 'GET', '/v1/webhooks', null, $many('webhook'), 'list'];
        yield 'webhooks.create' => [static fn (HsrcpayClient $c) => $c->webhooks->create(['endpoint' => 'https://shop.test/hook', 'enabled_events' => ['payment.succeeded'], 'account_id' => 'acc_1']), 'POST', '/v1/webhooks?account_id=acc_1', ['endpoint' => 'https://shop.test/hook', 'enabled_events' => ['payment.succeeded']], $one('webhook'), 'object'];
        yield 'webhooks.retrieve' => [static fn (HsrcpayClient $c) => $c->webhooks->retrieve('wh_1'), 'GET', '/v1/webhooks/wh_1', null, $one('webhook'), 'object'];
        yield 'webhooks.update' => [static fn (HsrcpayClient $c) => $c->webhooks->update('wh_1', ['enabled_events' => ['*']]), 'PUT', '/v1/webhooks/wh_1', ['enabled_events' => ['*']], $one('webhook'), 'object'];
        yield 'webhooks.delete' => [static fn (HsrcpayClient $c) => $c->webhooks->delete('wh_1'), 'DELETE', '/v1/webhooks/wh_1', null, MockHttpClient::noContent(), 'null'];
        yield 'webhooks.secret' => [static fn (HsrcpayClient $c) => $c->webhooks->secret('wh_1'), 'GET', '/v1/webhooks/wh_1/secret', null, $one('webhookSecret'), 'object'];
        yield 'webhooks.deliveries.list' => [static fn (HsrcpayClient $c) => $c->webhooks->deliveries->list(['webhook_id' => 'wh_1']), 'GET', '/v1/webhooks/deliveries?webhook_id=wh_1', null, $page('webhookDelivery'), 'page'];
        yield 'webhooks.deliveries.retrieve' => [static fn (HsrcpayClient $c) => $c->webhooks->deliveries->retrieve('whd_1'), 'GET', '/v1/webhooks/deliveries/whd_1', null, $one('webhookDelivery'), 'object'];
        yield 'reports.paymentsSummary' => [static fn (HsrcpayClient $c) => $c->reports->paymentsSummary(['from' => '2026-01-01', 'to' => '2026-01-31']), 'GET', '/v1/reports/payments-summary?from=2026-01-01&to=2026-01-31', null, $one('paymentsSummary'), 'object'];
        yield 'reports.export' => [static fn (HsrcpayClient $c) => $c->reports->export(['type' => 'payments', 'from' => '2026-01-01', 'to' => '2026-01-31', 'account_id' => 'acc_1']), 'POST', '/v1/reports/export?account_id=acc_1', ['type' => 'payments', 'from' => '2026-01-01', 'to' => '2026-01-31'], $one('reportExport'), 'object'];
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
        yield 'checkoutSessions.retrieveByToken' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->retrieveByToken('tok_1'), 'GET', '/v1/checkout-sessions/token/tok_1', null, MockHttpClient::ok(Fixtures::get('hostedCheckoutSession')), 'object'];
        yield 'checkoutSessions.updateAmount' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->updateAmount('tok_1', ['amount' => 2500]), 'PATCH', '/v1/checkout-sessions/token/tok_1/amount', ['amount' => 2500], MockHttpClient::ok(Fixtures::get('checkoutSession')), 'object'];
        yield 'checkoutSessions.prepare' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->prepare('tok_1', ['payer' => ['email' => 'ada@example.com']]), 'POST', '/v1/checkout-sessions/token/tok_1/prepare', ['payer' => ['email' => 'ada@example.com']], MockHttpClient::ok(['payment' => Fixtures::get('payment'), 'checkout_session' => Fixtures::get('checkoutSession')]), 'object'];
        yield 'checkoutSessions.useWallet' => [static fn (HsrcpayPublicClient $c) => $c->checkoutSessions->useWallet('tok_1', ['wallet_id' => null]), 'POST', '/v1/checkout-sessions/token/tok_1/wallet', ['wallet_id' => null], MockHttpClient::ok(Fixtures::get('hostedCheckoutSession')), 'object'];
        yield 'payments.retrieve' => [static fn (HsrcpayPublicClient $c) => $c->payments->retrieve('pay_1'), 'GET', '/v1/payments/pay_1', null, MockHttpClient::ok(Fixtures::get('payment')), 'object'];
        yield 'payments.confirm' => [static fn (HsrcpayPublicClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'card', 'data' => ['name' => 'A', 'pan' => '4242424242424242', 'month' => '12', 'year' => '2030', 'cvv' => '123']]]), 'POST', '/v1/payments/pay_1/confirm', ['payment_method' => ['type' => 'card', 'data' => ['name' => 'A', 'pan' => '4242424242424242', 'month' => '12', 'year' => '2030', 'cvv' => '123']]], MockHttpClient::ok(Fixtures::get('confirmData')), 'object'];
        yield 'payments.methods' => [static fn (HsrcpayPublicClient $c) => $c->payments->methods('pay_1'), 'GET', '/v1/payments/pay_1/methods', null, MockHttpClient::ok(Fixtures::get('availableMethods')), 'object'];
        yield 'payments.timeline' => [static fn (HsrcpayPublicClient $c) => $c->payments->timeline('pay_1'), 'GET', '/v1/payments/pay_1/timeline', null, MockHttpClient::ok(['entries' => [], 'has_more' => false]), 'object'];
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
        if ('null' === $result) {
            self::assertNull($value);
        } elseif ('bool' === $result) {
            self::assertTrue($value);
        } elseif ('page' === $result) {
            self::assertInstanceOf(Page::class, $value);
            self::assertCount(1, $value->data);
            self::assertIsArray($value->data[0]);
        } else {
            self::assertIsArray($value);
            self::assertNotSame([], $value);
            self::assertSame('list' === $result, array_is_list($value));
        }
    }
}
