<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\HsrcpayObject;
use Hsrcpay\Model;
use Hsrcpay\Tests\Support\Fixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Hydration of API objects, and the contract between the SDK models and real API payloads.
 */
final class ModelTest extends TestCase
{
    /** Wire fixture name => model it must satisfy. The fixtures are API payloads shared with the Node SDK. */
    private const CONTRACT = [
        'account' => 'Account', 'accountSetting' => 'AccountSetting', 'accountSettings' => 'AccountSettings',
        'activityEvent' => 'AccountActivityEvent', 'activityPage' => 'AccountActivityPage', 'address' => 'CustomerAddress',
        'attempt' => 'ChargeAttempt', 'attemptDetails' => 'ChargeAttemptDetails', 'availableMethods' => 'AvailableMethods',
        'bankDebitPaymentMethod' => 'PaymentMethod', 'bankTransferPaymentMethod' => 'PaymentMethod',
        'billingSettings' => 'BillingSettings', 'cardPaymentMethod' => 'PaymentMethod',
        'catalogLineItem' => 'CheckoutSessionLineItem', 'charge' => 'Charge', 'checkAllowed' => 'EntitlementCheck',
        'checkDenied' => 'EntitlementCheck', 'checkoutSession' => 'CheckoutSession', 'configRouting' => 'ConfigRouting',
        'confirmData' => 'ConfirmedPayment', 'creditAdjustment' => 'CreditAdjustment', 'creditLedgerEntry' => 'CreditLedgerEntry',
        'cryptoCharge' => 'Charge', 'cryptoPaymentMethod' => 'PaymentMethod', 'customer' => 'Customer',
        'customerCreditBalance' => 'CustomerCreditBalance', 'customerCreditTransaction' => 'CustomerCreditTransaction',
        'customLineItem' => 'CheckoutSessionLineItem', 'defaultBillingSettings' => 'BillingSettings',
        'disabledRoutingPolicy' => 'DisabledPolicy', 'dispute' => 'Dispute', 'dunningState' => 'SubscriptionDunningState',
        'executionStep' => 'ExecutionStep', 'feature' => 'Feature', 'feeRule' => 'FeeRule', 'feeRuleOptions' => 'FeeRuleOptions',
        'feeRuleView' => 'FeeRule', 'grant' => 'EntitlementGrant', 'hostedCardPaymentMethod' => 'PaymentMethod',
        'hostedCheckoutSession' => 'CheckoutSession', 'ingestItem' => 'MeterEventIngestResult', 'invoice' => 'Invoice',
        'invoiceLine' => 'InvoiceLineItem', 'meter' => 'Meter', 'meterEventIngestItemSample' => 'MeterEventIngestResult',
        'meterEventSummarySample' => 'MeterEventSummary', 'meterSample' => 'Meter', 'meterSummary' => 'MeterEventSummary',
        'payment' => 'Payment', 'paymentLink' => 'PaymentLink', 'paymentLinkCustomField' => 'PaymentLinkCustomField',
        'paymentLinkLineItem' => 'PaymentLinkLineItem', 'paymentLinkStats' => 'PaymentLinkStats', 'paymentMethod' => 'PaymentMethod',
        'paymentProvider' => 'PaymentProvider', 'paymentsSummary' => 'PaymentsSummary', 'preferences' => 'PaymentPreferences',
        'price' => 'Price', 'product' => 'Product', 'productFeature' => 'ProductFeature', 'productUsage' => 'ProductUsage',
        'providerConfig' => 'PaymentProviderConfig', 'providerField' => 'ProviderField', 'refund' => 'Refund',
        'reportCurrency' => 'ReportCurrencySummary', 'reportExport' => 'ReportExport', 'resolvedEntitlement' => 'ActiveEntitlement',
        'routingPlan' => 'RoutingPlan', 'routingPlanPayment' => 'RoutingPlanPayment', 'routingPolicy' => 'Policy',
        'routingPolicyRule' => 'PolicyRule', 'routingPolicyVersion' => 'PolicyVersion', 'routingSimulation' => 'Simulation',
        'savedRoutingPolicy' => 'SavedPolicy', 'searchHit' => 'SearchHit', 'settingsAuditEntry' => 'SettingsAuditEntry',
        'subscription' => 'Subscription', 'subscriptionChange' => 'SubscriptionChange',
        'subscriptionChangePreview' => 'SubscriptionChangePreview', 'subscriptionItem' => 'SubscriptionItem',
        'timelineEntry' => 'TimelineEntry', 'transaction' => 'Transaction', 'walletPaymentMethod' => 'PaymentMethod',
        'webhook' => 'Webhook', 'webhookAttempt' => 'WebhookDeliveryAttempt', 'webhookDelivery' => 'WebhookDelivery',
        'webhookSecret' => 'WebhookSecret',
    ];

    /**
     * @return iterable<string, array{string, class-string<HsrcpayObject>}>
     */
    public static function contract(): iterable
    {
        foreach (self::CONTRACT as $fixture => $model) {
            /** @var class-string<HsrcpayObject> $class */
            $class = 'Hsrcpay\\Model\\'.$model;
            yield $fixture => [$fixture, $class];
        }
    }

    /**
     * @param class-string<HsrcpayObject> $class
     */
    #[DataProvider('contract')]
    public function testFixtureMatchesModel(string $fixture, string $class): void
    {
        $data = Fixtures::get($fixture);
        self::assertSame([], $class::validate($data));
        /** @var array<string, mixed> $data */
        $object = $class::constructFrom($data);
        self::assertSame($data, $object->toArray());
        self::assertSame(json_encode($data), json_encode($object));
    }

    public function testHydratesNestedModelsAndLists(): void
    {
        $payment = Model\Payment::constructFrom(self::record('payment'));
        $policy = Model\Policy::constructFrom(self::record('routingPolicy'));

        self::assertSame('pay_1', $payment->id);
        self::assertSame('pay_1', $payment['id']);
        self::assertInstanceOf(Model\PaymentPreferences::class, $payment->preferences);
        self::assertContainsOnlyInstancesOf(Model\PolicyRule::class, $policy->rules);
    }

    public function testFillsDefaultsForMissingFields(): void
    {
        $customer = self::record('customer');
        unset($customer['metadata']);
        $object = Model\Customer::constructFrom($customer);

        self::assertSame([], $object->metadata);
        self::assertArrayNotHasKey('metadata', $object->toArray());
        self::assertNull($object['does_not_exist']);
        self::assertFalse(isset($object['does_not_exist']));
    }

    public function testReadsIntegerStrings(): void
    {
        $balance = Model\CustomerCreditBalance::constructFrom(['amount' => '1500'] + self::record('customerCreditBalance'));
        $huge = Model\CustomerCreditBalance::constructFrom(['amount' => '99999999999999999999'] + self::record('customerCreditBalance'));
        $range = Model\AmountRange::constructFrom(['min' => '-5', 'max' => null]);

        self::assertSame(1500, $balance->amount);
        self::assertSame('99999999999999999999', $huge->amount);
        self::assertSame(-5, $range->min);
        self::assertNull($range->max);
    }

    public function testPropertiesAreReadOnly(): void
    {
        $payment = Model\Payment::constructFrom(self::record('payment'));

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Hsrcpay\Model\Payment is immutable');
        // @phpstan-ignore assign.propertyReadOnly (the write must fail at runtime too)
        $payment->id = 'other';
    }

    public function testOffsetsAreReadOnly(): void
    {
        $payment = Model\Payment::constructFrom(self::record('payment'));

        $this->expectException(\LogicException::class);
        $payment['id'] = 'other';
    }

    public function testKeepsUnknownFields(): void
    {
        $payment = Model\Payment::constructFrom(['new_field' => 'x'] + self::record('payment'));

        self::assertSame('x', $payment['new_field']);
        self::assertSame('x', $payment->toArray()['new_field']);
    }

    public function testValidateReportsPathsOfMismatches(): void
    {
        $data = self::record('routingPolicy');
        $data['rules'] = [['bad' => true]];
        unset($data['id']);
        $issues = Model\Policy::validate($data);

        self::assertNotSame([], $issues);
        self::assertContains('id: required', $issues);
        self::assertNotEmpty(array_filter($issues, static fn (string $issue): bool => str_starts_with($issue, 'rules.0.')));
        self::assertSame(['(root): expected an object'], Model\Payment::validate([1, 2]));
        self::assertSame(['(root): expected an object'], Model\Payment::validate('x'));
    }

    /**
     * @return array<string, mixed>
     */
    private static function record(string $fixture): array
    {
        $data = Fixtures::get($fixture);

        /** @var array<string, mixed> $data */
        return $data;
    }
}
