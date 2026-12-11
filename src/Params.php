<?php

declare(strict_types=1);

namespace Hsrcpay;

/**
 * Request parameter shapes of every API call, for static analysis (PHPStan, Psalm, IDEs).
 *
 * Import one with `@phpstan-import-type CreatePaymentParams from \Hsrcpay\Params`. Keys follow the API spelling.
 *
 * @phpstan-type AcceptDisputeParams array{account_id?: string}
 * @phpstan-type AdjustCreditLedgerParams array{feature: string, amount: string, reason: string, idempotency_key: string, account_id?: string}
 * @phpstan-type AdjustCustomerCreditParams array{currency: string, amount: int, reason?: string, metadata?: array<string, mixed>}
 * @phpstan-type ApplyCustomerCreditParams array{invoice_id: string, max_amount?: int}
 * @phpstan-type AttachPaymentMethodParams array{customer_id: string}
 * @phpstan-type BinRangeParams array{from: string, to: string}
 * @phpstan-type CancelSubscriptionParams array{cancel_at_period_end?: bool, canceled_reason?: string, prorate?: bool}
 * @phpstan-type CancelSubscriptionChangeParams array{canceled_reason?: string}
 * @phpstan-type CardParams array{name: string, pan: string, month: string, year: string, cvv: string}
 * @phpstan-type CardPreferencesParams array{authentication: string}
 * @phpstan-type ChangeSubscriptionParams array{change_type: string, item_id?: string, price_id?: string, quantity?: int, timing?: string, proration_behavior?: string, payment_behavior?: string}
 * @phpstan-type CheckEntitlementParams array{lookup_key: string, account_id?: string, customer_id?: string, customer_external_reference?: string, quantity?: int, current_usage?: int, consume?: bool, idempotency_key?: string}
 * @phpstan-type CheckoutLineItemInputParams array{price_id: string, quantity?: int}
 * @phpstan-type CheckoutPayerParams array{name?: string, email?: string, phone?: string, locale?: string, billing_address?: array<string, mixed>|null, shipping_address?: array<string, mixed>|null, custom_fields_values?: array<string, mixed>}
 * @phpstan-type CloseTestDisputeParams array{outcome: string, account_id?: string}
 * @phpstan-type CollectionSettingsUpdateParams array{default_behavior?: string, days_until_due?: int}
 * @phpstan-type ConfirmPaymentParams array{payment_method: PaymentMethodInputParams, preferences?: PaymentPreferencesParams, payer_identity?: PayerIdentityParams}
 * @phpstan-type CreateCheckoutSessionParams array{currency: string, account_id?: string, customer_id?: string, amount?: int, url?: string, line_items?: list<CheckoutLineItemInputParams>, success_url?: string, cancel_url?: string, return_url?: string, metadata?: array<string, mixed>, expires_at?: string}
 * @phpstan-type CreateCryptoPaymentMethodParams array{asset: string, network: string, account_id?: string, customer_id?: string, metadata?: array<string, mixed>, payer_address?: string, refund_address?: string}
 * @phpstan-type CreateCustomerParams array{name: string, account_id?: string, email?: string, phone?: string, country?: string, external_reference?: string, alternate_emails?: list<string>, metadata?: array<string, mixed>, addresses?: list<CustomerAddressInputParams>}
 * @phpstan-type CreateCustomerAddressParams array{type: string, is_default: bool, country: string, label?: string, city?: string, state?: string, line1?: string, line2?: string, zip?: string}
 * @phpstan-type CreateEntitlementGrantParams array{feature_id: string, value: array<string, mixed>, account_id?: string, mode?: string, reason?: string, starts_at?: string, expires_at?: string}
 * @phpstan-type CreateFeatureParams array{lookup_key: string, name: string, type: string, account_id?: string, description?: string, aggregation?: string, config_kind?: string, allowed_values?: list<mixed>, unit_label?: string, meter_id?: string, metadata?: array<string, mixed>}
 * @phpstan-type CreateFeeRuleParams array{percent_bps: int, fixed_minor: int, fixed_currency: string, method_key?: string, installments?: int, card_origin?: string, currency?: string}
 * @phpstan-type CreateInvoiceParams array{customer_id: string, currency: string, account_id?: string, subscription_id?: string, reason?: string, description?: string, metadata?: array<string, mixed>, lines?: list<NewInvoiceLineParams>}
 * @phpstan-type CreateMeterParams array{event_name: string, display_name: string, aggregation: string, account_id?: string, value_key?: string, customer_key?: string}
 * @phpstan-type CreatePaymentParams array{account_id?: string, amount?: int, currency?: string, customer_id?: string, product_id?: string, price_id?: string, preferences?: PaymentPreferencesParams, installments?: int, metadata?: array<string, mixed>}
 * @phpstan-type CreatePaymentLinkParams array{name: string, currency: string, amount_mode: string, account_id?: string, fixed_amount?: mixed, customer_input_min?: mixed, customer_input_max?: mixed, customer_input_preset?: mixed, collect_address?: string, collect_phone?: bool, after_completion_type?: string, after_completion_url?: string, after_completion_message?: string, expires_at?: string, metadata?: array<string, mixed>}
 * @phpstan-type CreatePaymentProviderConfigParams array{provider_identifier: string, credentials: mixed, allowed_capabilities: list<mixed>, name?: string, status?: string, options?: array<string, mixed>, metadata?: array<string, mixed>}
 * @phpstan-type CreatePriceParams array{type: string, currency: string, lookup_key?: string, name?: string, description?: string, status?: string, interval?: string, interval_count?: int, amount?: int, tax_behavior?: string, billing_scheme?: string, usage_type?: string, meter_id?: string, tiers_mode?: string, tiers?: list<PriceTierInputParams>, custom_unit_amount?: CustomUnitAmountInputParams, transform_quantity?: TransformQuantityInputParams, trial_period_days?: int, metadata?: array<string, mixed>, set_as_default?: bool}
 * @phpstan-type CreateProductParams array{name: string, account_id?: string, lookup_key?: string, status?: string, type?: string, description?: string, category?: string, images?: list<string>, marketing_features?: list<array<string, mixed>>, package_dimensions?: array<string, mixed>, shippable?: bool, statement_descriptor?: string, tax_code?: string, unit_label?: string, entitlement_priority?: int, url?: string, metadata?: array<string, mixed>, default_price_data?: PriceDataParams}
 * @phpstan-type CreateSubscriptionParams array{customer_id: string, currency: string, items: list<SubscriptionItemInputParams>, account_id?: string, payment_method_id?: string, metadata?: array<string, mixed>, trial_period_days?: int, collection_behavior?: string, days_until_due?: int}
 * @phpstan-type CreateTestDisputeParams array{payment_id: string, account_id?: string, reason?: string, amount?: int, metadata?: array<string, string>}
 * @phpstan-type CreateWebhookParams array{endpoint: string, enabled_events: list<string>, account_id?: string}
 * @phpstan-type CryptoInputParams array{asset: string, network: string, payer_address?: string, refund_address?: string}
 * @phpstan-type CustomUnitAmountInputParams array{minimum?: int, maximum?: int, preset?: int}
 * @phpstan-type CustomerAddressInputParams array{type: string, country: string, id?: string, is_default?: bool, label?: string, city?: string, state?: string, line1?: string, line2?: string, zip?: string}
 * @phpstan-type CustomerEmailSettingsUpdateParams array{enabled?: bool, invoice_sent?: bool, payment_failed?: bool, receipt?: bool, trial_ending?: bool, upcoming_renewal?: bool, subscription_canceled?: bool}
 * @phpstan-type DisablePolicyParams array{account_id?: string}
 * @phpstan-type DisputeEvidenceInputParams array{product_description?: string, customer_name?: string, customer_email?: string, customer_communication?: string, shipping_carrier?: string, shipping_tracking_number?: string, shipping_date?: string, refund_policy?: string, cancellation_policy?: string, uncategorized_text?: string}
 * @phpstan-type DunningSettingsUpdateParams array{retry_schedule_days?: list<int>, end_action?: string, retry_hard_declines?: bool, continue_renewals_while_past_due?: bool}
 * @phpstan-type ExportReportParams array{type: string, account_id?: string, from?: string, to?: string, currency?: string}
 * @phpstan-type FeatureScopeParams array{account_id?: string}
 * @phpstan-type GetConfigRoutingParams array{account_id?: string}
 * @phpstan-type GetPaymentsSummaryParams array{account_id?: string, from?: string, to?: string, currency?: string}
 * @phpstan-type IngestMeterEventsParams array{events: array<string, mixed>, account_id?: string}
 * @phpstan-type InstallmentRangeParams array{min?: int, max?: int}
 * @phpstan-type InvoiceSettingsUpdateParams array{number_prefix?: string}
 * @phpstan-type IssueCustomerCreditParams array{currency: string, amount: int, reason: string, subscription_change_id?: string, metadata?: array<string, mixed>}
 * @phpstan-type ListAccountActivityParams array{actor_type?: list<string>, action?: string, resource_type?: string, resource_id?: string, from?: string, to?: string, starting_after?: string, limit?: int, actor_id?: string}
 * @phpstan-type ListActiveEntitlementsParams array{account_id?: string}
 * @phpstan-type ListChargesParams array{page?: int, limit?: int, account_id?: string}
 * @phpstan-type ListCheckoutSessionsParams array{account_id?: string, page?: int, limit?: int}
 * @phpstan-type ListCreditBalancesParams array{currency?: string}
 * @phpstan-type ListCreditLedgerParams array{page?: int, limit?: int, feature?: string, account_id?: string}
 * @phpstan-type ListCreditTransactionsParams array{page?: int, limit?: int, currency?: string, type?: string}
 * @phpstan-type ListCustomersParams array{page?: int, limit?: int, external_reference?: string, account_id?: string}
 * @phpstan-type ListDisputesParams array{page?: int, limit?: int, status?: string, payment_id?: string, account_id?: string}
 * @phpstan-type ListEntitlementGrantsParams array{page?: int, limit?: int, account_id?: string}
 * @phpstan-type ListFeaturesParams array{account_id?: string, lookup_key?: string, type?: string, status?: string, page?: int, limit?: int}
 * @phpstan-type ListInvoicesParams array{page?: int, limit?: int, customer_id?: string, status?: string, account_id?: string}
 * @phpstan-type ListMeterEventSummariesParams array{customer_id: string, start_time: string, end_time: string, value_grouping_window?: string, account_id?: string}
 * @phpstan-type ListMetersParams array{page?: int, limit?: int, status?: string, account_id?: string}
 * @phpstan-type ListPaymentLinksParams array{account_id?: string, page?: int, limit?: int}
 * @phpstan-type ListPaymentMethodsParams array{page?: int, limit?: int, customer_id?: string, account_id?: string}
 * @phpstan-type ListPaymentProviderConfigsParams array{page?: int, limit?: int, account_id?: string}
 * @phpstan-type ListPaymentProvidersParams array{sandbox_mode?: bool, account_id?: string, query?: string, method_kind?: string, method_key?: string, country?: string, page?: int, limit?: int}
 * @phpstan-type ListPaymentsParams array{page?: int, limit?: int, account_id?: string, customer_id?: string, product_id?: string, include_charges?: bool, include_routing_plans?: bool, include_events?: bool, include_customer?: bool}
 * @phpstan-type ListPolicyVersionsParams array{page?: int, limit?: int, account_id?: string}
 * @phpstan-type ListPricesParams array{lookup_keys?: list<string>, account_id?: string, product_id?: string, status?: string, type?: string, currency?: string, page?: int, limit?: int}
 * @phpstan-type ListProductFeaturesParams array{account_id?: string}
 * @phpstan-type ListProductPricesParams array{status?: string, type?: string, currency?: string, page?: int, limit?: int}
 * @phpstan-type ListProductsParams array{account_id?: string, status?: string, type?: string, category?: string, query?: string, page?: int, limit?: int}
 * @phpstan-type ListRefundsParams array{page?: int, limit?: int, payment_id?: string, charge_id?: string, account_id?: string}
 * @phpstan-type ListRoutingPlansParams array{page?: int, limit?: int, account_id?: string, include_attempts?: bool, include_charges?: bool, include_payment?: bool}
 * @phpstan-type ListSettingsAuditParams array{key?: string, limit?: int, starting_after?: string}
 * @phpstan-type ListSubscriptionsParams array{page?: int, limit?: int, customer_id?: string, status?: string, account_id?: string}
 * @phpstan-type ListTimelineParams array{limit?: int, starting_after?: string}
 * @phpstan-type ListWebhookDeliveriesParams array{page?: int, limit?: int, account_id?: string, webhook_id?: string}
 * @phpstan-type ListWebhooksParams array{account_id?: string}
 * @phpstan-type MeterEventParams array{event_name: string, timestamp: string, payload: array<string, mixed>, identifier?: string}
 * @phpstan-type MeterScopeParams array{account_id?: string}
 * @phpstan-type NewInvoiceLineParams array{type: string, description: string, amount: int, currency: string, quantity?: int, unit_amount?: int, subscription_id?: string, subscription_item_id?: string, price_id?: string, metadata?: array<string, mixed>}
 * @phpstan-type OpenPaymentLinkParams array{checkout_base_url?: string}
 * @phpstan-type PayerIdentityParams array{ip_address?: string|null, user_agent?: string|null, ip_address_details?: array<string, mixed>|null}
 * @phpstan-type PaymentMethodInputParams array{type: 'card', data: CardParams, save?: bool}|array{type: 'wallet', data: WalletInputParams, save?: bool}|array{type: 'crypto', data: CryptoInputParams, save?: bool}|array{type: 'card', hosted: true}|array{id: string}
 * @phpstan-type PaymentPreferencesParams array{methodKinds?: list<string>, capture?: string, card?: CardPreferencesParams, reuse?: string, channel?: string, configIds?: list<string>}
 * @phpstan-type PrepareCheckoutSessionParams array{payer?: CheckoutPayerParams}
 * @phpstan-type PriceDataParams array{type: string, currency: string, lookup_key?: string, name?: string, description?: string, status?: string, interval?: string, interval_count?: int, amount?: int, tax_behavior?: string, billing_scheme?: string, usage_type?: string, meter_id?: string, tiers_mode?: string, tiers?: list<PriceTierInputParams>, custom_unit_amount?: CustomUnitAmountInputParams, transform_quantity?: TransformQuantityInputParams, trial_period_days?: int, metadata?: array<string, mixed>}
 * @phpstan-type PriceTierInputParams array{up_to: int|null, unit_amount?: int, flat_amount?: int}
 * @phpstan-type ProrationSettingsUpdateParams array{default_behavior?: string}
 * @phpstan-type RefundDestinationInputParams array{address: string, network: string, asset?: string, memo?: string}
 * @phpstan-type RefundPaymentParams array{reason?: string, reason_other?: string, metadata?: array<string, mixed>, destination?: RefundDestinationInputParams, overpay_return?: bool}
 * @phpstan-type RemoveProductFeatureParams array{account_id?: string, price_id?: string}
 * @phpstan-type RenewalSettingsUpdateParams array{reminder_days_before?: int}
 * @phpstan-type RetrieveBillingSettingsParams array{account_id?: string}
 * @phpstan-type RetrieveChargeParams array{include_attempt_details?: bool}
 * @phpstan-type RetrieveDisputeParams array{account_id?: string}
 * @phpstan-type RetrievePaymentParams array{account_id?: string, include_charges?: bool, include_routing_plans?: bool, include_events?: bool, include_customer?: bool}
 * @phpstan-type RetrievePaymentProviderParams array{sandbox_mode?: bool, account_id?: string}
 * @phpstan-type RetrievePolicyParams array{account_id?: string}
 * @phpstan-type RetrieveRoutingPlanParams array{include_attempts?: bool, include_charges?: bool, include_payment?: bool}
 * @phpstan-type RevokeEntitlementGrantParams array{account_id?: string}
 * @phpstan-type RoutingRuleParams array{then: RuleTargetParams, when?: RuleConditionsParams}
 * @phpstan-type RuleConditionsParams array{methodKinds?: list<string>, methodKeys?: list<string>, currencies?: list<string>, amountMinor?: array<string, mixed>, cardNetworks?: list<string>, cardCountries?: list<string>, issuers?: list<string>, binRanges?: list<BinRangeParams>, installments?: InstallmentRangeParams, metadata?: array<string, string>}
 * @phpstan-type RuleTargetParams array{configIds: list<string>, strategy: string, weights?: array<string, float>}
 * @phpstan-type SampleCardParams array{brand: string, acceptance_networks?: list<string>, funding?: string, country?: string, issuer?: string, bin?: string, three_ds?: string, issuer_requires_three_ds?: bool, token_source?: string, platform_holds_card_data?: bool}
 * @phpstan-type SamplePreferencesParams array{method_kinds?: list<string>, capture?: string, card_authentication?: string, reuse?: string, channel?: string, config_ids?: list<string>}
 * @phpstan-type SavePolicyParams array{rules: list<RoutingRuleParams>, account_id?: string, layout?: mixed}
 * @phpstan-type SearchCheckoutSessionsParams array{q: string, account_id: string}
 * @phpstan-type SearchParamsParams array{account_id: string, category: string}
 * @phpstan-type SetProductFeatureParams array{value: array<string, mixed>, account_id?: string, price_id?: string|null}
 * @phpstan-type SimulateRoutingParams array{sample: SimulationSampleParams, account_id?: string, rules?: list<RoutingRuleParams>}
 * @phpstan-type SimulationSampleParams array{amount_minor: int, currency: string, method: array<string, mixed>, customer_country?: string, installments?: int, preferences?: SamplePreferencesParams, metadata?: array<string, string>, seed?: int}
 * @phpstan-type SubscriptionItemInputParams array{price_id: string, quantity?: int, metadata?: array<string, mixed>}
 * @phpstan-type TransformQuantityInputParams array{divide_by: int, round: string}
 * @phpstan-type TrialSettingsUpdateParams array{end_without_payment_method?: string, reminder_days_before?: int}
 * @phpstan-type UpdateAccountParams array{name?: string, country?: string, currency?: string, timezone?: string, metadata?: array<string, mixed>}
 * @phpstan-type UpdateAccountSettingsParams array{changes: array<string, mixed>, expected?: array<string, string|null>}
 * @phpstan-type UpdateBillingSettingsParams array{account_id?: string, collection?: CollectionSettingsUpdateParams, dunning?: DunningSettingsUpdateParams, trial?: TrialSettingsUpdateParams, renewal?: RenewalSettingsUpdateParams, proration?: ProrationSettingsUpdateParams, invoice?: InvoiceSettingsUpdateParams, customer_emails?: CustomerEmailSettingsUpdateParams}
 * @phpstan-type UpdateCheckoutAmountParams array{amount: int}
 * @phpstan-type UpdateCheckoutSessionParams array{status?: string, metadata?: array<string, mixed>}
 * @phpstan-type UpdateCustomerParams array{name?: string, email?: string, phone?: string, country?: string, metadata?: array<string, mixed>}
 * @phpstan-type UpdateCustomerAddressParams array{label?: string, country?: string, city?: string, state?: string, line1?: string, line2?: string, zip?: string}
 * @phpstan-type UpdateDisputeParams array{account_id?: string, evidence?: DisputeEvidenceInputParams, metadata?: array<string, string>, submit?: bool}
 * @phpstan-type UpdateFeatureParams array{account_id?: string, name?: string, description?: string|null, aggregation?: string, metadata?: array<string, mixed>, type?: string, meter_id?: string|null}
 * @phpstan-type UpdateFeeRuleParams array{method_key?: string|null, installments?: int|null, card_origin?: string|null, currency?: string|null, percent_bps?: int, fixed_minor?: int, fixed_currency?: string}
 * @phpstan-type UpdateInvoiceParams array{description?: string|null, collection_behavior?: string|null, metadata?: array<string, mixed>}
 * @phpstan-type UpdateInvoiceLineParams array{type?: string, description?: string, quantity?: int|null, unit_amount?: int|null, amount?: int, currency?: string, subscription_id?: string|null, subscription_item_id?: string|null, price_id?: string|null, metadata?: array<string, mixed>}
 * @phpstan-type UpdateMeterParams array{account_id?: string, display_name?: string, status?: string, event_name?: string, aggregation?: string, value_key?: string, customer_key?: string}
 * @phpstan-type UpdatePaymentLinkParams array{name?: string, status?: string, currency?: string, amount_mode?: string, fixed_amount?: mixed, customer_input_min?: mixed, customer_input_max?: mixed, customer_input_preset?: mixed, collect_address?: string, collect_phone?: bool, after_completion_type?: string, after_completion_url?: string|null, after_completion_message?: string|null, expires_at?: string|null, metadata?: array<string, mixed>}
 * @phpstan-type UpdatePaymentProviderConfigParams array{name?: string, status?: string, credentials?: mixed, options?: array<string, mixed>, allowed_capabilities?: list<mixed>, metadata?: array<string, mixed>}
 * @phpstan-type UpdatePriceParams array{lookup_key?: string, name?: string, description?: string|null, tax_behavior?: string, meter_id?: string|null, metadata?: array<string, mixed>}
 * @phpstan-type UpdateProductParams array{lookup_key?: string, name?: string, default_price_id?: string|null, description?: string|null, category?: string|null, images?: list<string>, marketing_features?: list<array<string, mixed>>, package_dimensions?: array<string, mixed>|null, shippable?: bool|null, statement_descriptor?: string|null, tax_code?: string|null, unit_label?: string|null, entitlement_priority?: int, url?: string|null, metadata?: array<string, mixed>}
 * @phpstan-type UpdateSubscriptionParams array{payment_method_id?: string|null, metadata?: array<string, mixed>, collection_behavior?: string|null, days_until_due?: int|null}
 * @phpstan-type WalletInputParams array{brand: string, handle?: string, cashtag?: string}
 */
final class Params
{
    /** Required keys per shape, checked before a request is sent. */
    public const REQUIRED = [
        'AcceptDispute' => [],
        'AdjustCreditLedger' => ['feature', 'amount', 'reason', 'idempotency_key'],
        'AdjustCustomerCredit' => ['currency', 'amount'],
        'ApplyCustomerCredit' => ['invoice_id'],
        'AttachPaymentMethod' => ['customer_id'],
        'BinRange' => ['from', 'to'],
        'CancelSubscription' => [],
        'CancelSubscriptionChange' => [],
        'Card' => ['name', 'pan', 'month', 'year', 'cvv'],
        'CardPreferences' => ['authentication'],
        'ChangeSubscription' => ['change_type'],
        'CheckEntitlement' => ['lookup_key'],
        'CheckoutLineItemInput' => ['price_id'],
        'CheckoutPayer' => [],
        'CloseTestDispute' => ['outcome'],
        'CollectionSettingsUpdate' => [],
        'ConfirmPayment' => ['payment_method'],
        'CreateCheckoutSession' => ['currency'],
        'CreateCryptoPaymentMethod' => ['asset', 'network'],
        'CreateCustomer' => ['name'],
        'CreateCustomerAddress' => ['type', 'is_default', 'country'],
        'CreateEntitlementGrant' => ['feature_id', 'value'],
        'CreateFeature' => ['lookup_key', 'name', 'type'],
        'CreateFeeRule' => ['percent_bps', 'fixed_minor', 'fixed_currency'],
        'CreateInvoice' => ['customer_id', 'currency'],
        'CreateMeter' => ['event_name', 'display_name', 'aggregation'],
        'CreatePayment' => [],
        'CreatePaymentLink' => ['name', 'currency', 'amount_mode'],
        'CreatePaymentProviderConfig' => ['provider_identifier', 'credentials', 'allowed_capabilities'],
        'CreatePrice' => ['type', 'currency'],
        'CreateProduct' => ['name'],
        'CreateSubscription' => ['customer_id', 'currency', 'items'],
        'CreateTestDispute' => ['payment_id'],
        'CreateWebhook' => ['endpoint', 'enabled_events'],
        'CryptoInput' => ['asset', 'network'],
        'CustomUnitAmountInput' => [],
        'CustomerAddressInput' => ['type', 'country'],
        'CustomerEmailSettingsUpdate' => [],
        'DisablePolicy' => [],
        'DisputeEvidenceInput' => [],
        'DunningSettingsUpdate' => [],
        'ExportReport' => ['type'],
        'FeatureScope' => [],
        'GetConfigRouting' => [],
        'GetPaymentsSummary' => [],
        'IngestMeterEvents' => ['events'],
        'InstallmentRange' => [],
        'InvoiceSettingsUpdate' => [],
        'IssueCustomerCredit' => ['currency', 'amount', 'reason'],
        'ListAccountActivity' => [],
        'ListActiveEntitlements' => [],
        'ListCharges' => [],
        'ListCheckoutSessions' => [],
        'ListCreditBalances' => [],
        'ListCreditLedger' => [],
        'ListCreditTransactions' => [],
        'ListCustomers' => [],
        'ListDisputes' => [],
        'ListEntitlementGrants' => [],
        'ListFeatures' => [],
        'ListInvoices' => [],
        'ListMeterEventSummaries' => ['customer_id', 'start_time', 'end_time'],
        'ListMeters' => [],
        'ListPaymentLinks' => [],
        'ListPaymentMethods' => [],
        'ListPaymentProviderConfigs' => [],
        'ListPaymentProviders' => [],
        'ListPayments' => [],
        'ListPolicyVersions' => [],
        'ListPrices' => [],
        'ListProductFeatures' => [],
        'ListProductPrices' => [],
        'ListProducts' => [],
        'ListRefunds' => [],
        'ListRoutingPlans' => [],
        'ListSettingsAudit' => [],
        'ListSubscriptions' => [],
        'ListTimeline' => [],
        'ListWebhookDeliveries' => [],
        'ListWebhooks' => [],
        'MeterEvent' => ['event_name', 'timestamp', 'payload'],
        'MeterScope' => [],
        'NewInvoiceLine' => ['type', 'description', 'amount', 'currency'],
        'OpenPaymentLink' => [],
        'PayerIdentity' => [],
        'PaymentPreferences' => [],
        'PrepareCheckoutSession' => [],
        'PriceData' => ['type', 'currency'],
        'PriceTierInput' => ['up_to'],
        'ProrationSettingsUpdate' => [],
        'RefundDestinationInput' => ['address', 'network'],
        'RefundPayment' => [],
        'RemoveProductFeature' => [],
        'RenewalSettingsUpdate' => [],
        'RetrieveBillingSettings' => [],
        'RetrieveCharge' => [],
        'RetrieveDispute' => [],
        'RetrievePayment' => [],
        'RetrievePaymentProvider' => [],
        'RetrievePolicy' => [],
        'RetrieveRoutingPlan' => [],
        'RevokeEntitlementGrant' => [],
        'RoutingRule' => ['then'],
        'RuleConditions' => [],
        'RuleTarget' => ['configIds', 'strategy'],
        'SampleCard' => ['brand'],
        'SamplePreferences' => [],
        'SavePolicy' => ['rules'],
        'SearchCheckoutSessions' => ['q', 'account_id'],
        'SearchParams' => ['account_id', 'category'],
        'SetProductFeature' => ['value'],
        'SimulateRouting' => ['sample'],
        'SimulationSample' => ['amount_minor', 'currency', 'method'],
        'SubscriptionItemInput' => ['price_id'],
        'TransformQuantityInput' => ['divide_by', 'round'],
        'TrialSettingsUpdate' => [],
        'UpdateAccount' => [],
        'UpdateAccountSettings' => ['changes'],
        'UpdateBillingSettings' => [],
        'UpdateCheckoutAmount' => ['amount'],
        'UpdateCheckoutSession' => [],
        'UpdateCustomer' => [],
        'UpdateCustomerAddress' => [],
        'UpdateDispute' => [],
        'UpdateFeature' => [],
        'UpdateFeeRule' => [],
        'UpdateInvoice' => [],
        'UpdateInvoiceLine' => [],
        'UpdateMeter' => [],
        'UpdatePaymentLink' => [],
        'UpdatePaymentProviderConfig' => [],
        'UpdatePrice' => [],
        'UpdateProduct' => [],
        'UpdateSubscription' => [],
        'WalletInput' => ['brand'],
    ];

    /** Every key a shape accepts; other keys are refused before a request is sent. */
    public const KEYS = [
        'AcceptDispute' => ['account_id'],
        'AdjustCreditLedger' => ['feature', 'amount', 'reason', 'idempotency_key', 'account_id'],
        'AdjustCustomerCredit' => ['currency', 'amount', 'reason', 'metadata'],
        'ApplyCustomerCredit' => ['invoice_id', 'max_amount'],
        'AttachPaymentMethod' => ['customer_id'],
        'BinRange' => ['from', 'to'],
        'CancelSubscription' => ['cancel_at_period_end', 'canceled_reason', 'prorate'],
        'CancelSubscriptionChange' => ['canceled_reason'],
        'Card' => ['name', 'pan', 'month', 'year', 'cvv'],
        'CardPreferences' => ['authentication'],
        'ChangeSubscription' => ['change_type', 'item_id', 'price_id', 'quantity', 'timing', 'proration_behavior', 'payment_behavior'],
        'CheckEntitlement' => ['lookup_key', 'account_id', 'customer_id', 'customer_external_reference', 'quantity', 'current_usage', 'consume', 'idempotency_key'],
        'CheckoutLineItemInput' => ['price_id', 'quantity'],
        'CheckoutPayer' => ['name', 'email', 'phone', 'locale', 'billing_address', 'shipping_address', 'custom_fields_values'],
        'CloseTestDispute' => ['outcome', 'account_id'],
        'CollectionSettingsUpdate' => ['default_behavior', 'days_until_due'],
        'ConfirmPayment' => ['payment_method', 'preferences', 'payer_identity'],
        'CreateCheckoutSession' => ['currency', 'account_id', 'customer_id', 'amount', 'url', 'line_items', 'success_url', 'cancel_url', 'return_url', 'metadata', 'expires_at'],
        'CreateCryptoPaymentMethod' => ['asset', 'network', 'account_id', 'customer_id', 'metadata', 'payer_address', 'refund_address'],
        'CreateCustomer' => ['name', 'account_id', 'email', 'phone', 'country', 'external_reference', 'alternate_emails', 'metadata', 'addresses'],
        'CreateCustomerAddress' => ['type', 'is_default', 'country', 'label', 'city', 'state', 'line1', 'line2', 'zip'],
        'CreateEntitlementGrant' => ['feature_id', 'value', 'account_id', 'mode', 'reason', 'starts_at', 'expires_at'],
        'CreateFeature' => ['lookup_key', 'name', 'type', 'account_id', 'description', 'aggregation', 'config_kind', 'allowed_values', 'unit_label', 'meter_id', 'metadata'],
        'CreateFeeRule' => ['percent_bps', 'fixed_minor', 'fixed_currency', 'method_key', 'installments', 'card_origin', 'currency'],
        'CreateInvoice' => ['customer_id', 'currency', 'account_id', 'subscription_id', 'reason', 'description', 'metadata', 'lines'],
        'CreateMeter' => ['event_name', 'display_name', 'aggregation', 'account_id', 'value_key', 'customer_key'],
        'CreatePayment' => ['account_id', 'amount', 'currency', 'customer_id', 'product_id', 'price_id', 'preferences', 'installments', 'metadata'],
        'CreatePaymentLink' => ['name', 'currency', 'amount_mode', 'account_id', 'fixed_amount', 'customer_input_min', 'customer_input_max', 'customer_input_preset', 'collect_address', 'collect_phone', 'after_completion_type', 'after_completion_url', 'after_completion_message', 'expires_at', 'metadata'],
        'CreatePaymentProviderConfig' => ['provider_identifier', 'credentials', 'allowed_capabilities', 'name', 'status', 'options', 'metadata'],
        'CreatePrice' => ['type', 'currency', 'lookup_key', 'name', 'description', 'status', 'interval', 'interval_count', 'amount', 'tax_behavior', 'billing_scheme', 'usage_type', 'meter_id', 'tiers_mode', 'tiers', 'custom_unit_amount', 'transform_quantity', 'trial_period_days', 'metadata', 'set_as_default'],
        'CreateProduct' => ['name', 'account_id', 'lookup_key', 'status', 'type', 'description', 'category', 'images', 'marketing_features', 'package_dimensions', 'shippable', 'statement_descriptor', 'tax_code', 'unit_label', 'entitlement_priority', 'url', 'metadata', 'default_price_data'],
        'CreateSubscription' => ['customer_id', 'currency', 'items', 'account_id', 'payment_method_id', 'metadata', 'trial_period_days', 'collection_behavior', 'days_until_due'],
        'CreateTestDispute' => ['payment_id', 'account_id', 'reason', 'amount', 'metadata'],
        'CreateWebhook' => ['endpoint', 'enabled_events', 'account_id'],
        'CryptoInput' => ['asset', 'network', 'payer_address', 'refund_address'],
        'CustomUnitAmountInput' => ['minimum', 'maximum', 'preset'],
        'CustomerAddressInput' => ['type', 'country', 'id', 'is_default', 'label', 'city', 'state', 'line1', 'line2', 'zip'],
        'CustomerEmailSettingsUpdate' => ['enabled', 'invoice_sent', 'payment_failed', 'receipt', 'trial_ending', 'upcoming_renewal', 'subscription_canceled'],
        'DisablePolicy' => ['account_id'],
        'DisputeEvidenceInput' => ['product_description', 'customer_name', 'customer_email', 'customer_communication', 'shipping_carrier', 'shipping_tracking_number', 'shipping_date', 'refund_policy', 'cancellation_policy', 'uncategorized_text'],
        'DunningSettingsUpdate' => ['retry_schedule_days', 'end_action', 'retry_hard_declines', 'continue_renewals_while_past_due'],
        'ExportReport' => ['type', 'account_id', 'from', 'to', 'currency'],
        'FeatureScope' => ['account_id'],
        'GetConfigRouting' => ['account_id'],
        'GetPaymentsSummary' => ['account_id', 'from', 'to', 'currency'],
        'IngestMeterEvents' => ['events', 'account_id'],
        'InstallmentRange' => ['min', 'max'],
        'InvoiceSettingsUpdate' => ['number_prefix'],
        'IssueCustomerCredit' => ['currency', 'amount', 'reason', 'subscription_change_id', 'metadata'],
        'ListAccountActivity' => ['actor_type', 'action', 'resource_type', 'resource_id', 'from', 'to', 'starting_after', 'limit', 'actor_id'],
        'ListActiveEntitlements' => ['account_id'],
        'ListCharges' => ['page', 'limit', 'account_id'],
        'ListCheckoutSessions' => ['account_id', 'page', 'limit'],
        'ListCreditBalances' => ['currency'],
        'ListCreditLedger' => ['page', 'limit', 'feature', 'account_id'],
        'ListCreditTransactions' => ['page', 'limit', 'currency', 'type'],
        'ListCustomers' => ['page', 'limit', 'external_reference', 'account_id'],
        'ListDisputes' => ['page', 'limit', 'status', 'payment_id', 'account_id'],
        'ListEntitlementGrants' => ['page', 'limit', 'account_id'],
        'ListFeatures' => ['account_id', 'lookup_key', 'type', 'status', 'page', 'limit'],
        'ListInvoices' => ['page', 'limit', 'customer_id', 'status', 'account_id'],
        'ListMeterEventSummaries' => ['customer_id', 'start_time', 'end_time', 'value_grouping_window', 'account_id'],
        'ListMeters' => ['page', 'limit', 'status', 'account_id'],
        'ListPaymentLinks' => ['account_id', 'page', 'limit'],
        'ListPaymentMethods' => ['page', 'limit', 'customer_id', 'account_id'],
        'ListPaymentProviderConfigs' => ['page', 'limit', 'account_id'],
        'ListPaymentProviders' => ['sandbox_mode', 'account_id', 'query', 'method_kind', 'method_key', 'country', 'page', 'limit'],
        'ListPayments' => ['page', 'limit', 'account_id', 'customer_id', 'product_id', 'include_charges', 'include_routing_plans', 'include_events', 'include_customer'],
        'ListPolicyVersions' => ['page', 'limit', 'account_id'],
        'ListPrices' => ['lookup_keys', 'account_id', 'product_id', 'status', 'type', 'currency', 'page', 'limit'],
        'ListProductFeatures' => ['account_id'],
        'ListProductPrices' => ['status', 'type', 'currency', 'page', 'limit'],
        'ListProducts' => ['account_id', 'status', 'type', 'category', 'query', 'page', 'limit'],
        'ListRefunds' => ['page', 'limit', 'payment_id', 'charge_id', 'account_id'],
        'ListRoutingPlans' => ['page', 'limit', 'account_id', 'include_attempts', 'include_charges', 'include_payment'],
        'ListSettingsAudit' => ['key', 'limit', 'starting_after'],
        'ListSubscriptions' => ['page', 'limit', 'customer_id', 'status', 'account_id'],
        'ListTimeline' => ['limit', 'starting_after'],
        'ListWebhookDeliveries' => ['page', 'limit', 'account_id', 'webhook_id'],
        'ListWebhooks' => ['account_id'],
        'MeterEvent' => ['event_name', 'timestamp', 'payload', 'identifier'],
        'MeterScope' => ['account_id'],
        'NewInvoiceLine' => ['type', 'description', 'amount', 'currency', 'quantity', 'unit_amount', 'subscription_id', 'subscription_item_id', 'price_id', 'metadata'],
        'OpenPaymentLink' => ['checkout_base_url'],
        'PayerIdentity' => ['ip_address', 'user_agent', 'ip_address_details'],
        'PaymentPreferences' => ['methodKinds', 'capture', 'card', 'reuse', 'channel', 'configIds'],
        'PrepareCheckoutSession' => ['payer'],
        'PriceData' => ['type', 'currency', 'lookup_key', 'name', 'description', 'status', 'interval', 'interval_count', 'amount', 'tax_behavior', 'billing_scheme', 'usage_type', 'meter_id', 'tiers_mode', 'tiers', 'custom_unit_amount', 'transform_quantity', 'trial_period_days', 'metadata'],
        'PriceTierInput' => ['up_to', 'unit_amount', 'flat_amount'],
        'ProrationSettingsUpdate' => ['default_behavior'],
        'RefundDestinationInput' => ['address', 'network', 'asset', 'memo'],
        'RefundPayment' => ['reason', 'reason_other', 'metadata', 'destination', 'overpay_return'],
        'RemoveProductFeature' => ['account_id', 'price_id'],
        'RenewalSettingsUpdate' => ['reminder_days_before'],
        'RetrieveBillingSettings' => ['account_id'],
        'RetrieveCharge' => ['include_attempt_details'],
        'RetrieveDispute' => ['account_id'],
        'RetrievePayment' => ['account_id', 'include_charges', 'include_routing_plans', 'include_events', 'include_customer'],
        'RetrievePaymentProvider' => ['sandbox_mode', 'account_id'],
        'RetrievePolicy' => ['account_id'],
        'RetrieveRoutingPlan' => ['include_attempts', 'include_charges', 'include_payment'],
        'RevokeEntitlementGrant' => ['account_id'],
        'RoutingRule' => ['then', 'when'],
        'RuleConditions' => ['methodKinds', 'methodKeys', 'currencies', 'amountMinor', 'cardNetworks', 'cardCountries', 'issuers', 'binRanges', 'installments', 'metadata'],
        'RuleTarget' => ['configIds', 'strategy', 'weights'],
        'SampleCard' => ['brand', 'acceptance_networks', 'funding', 'country', 'issuer', 'bin', 'three_ds', 'issuer_requires_three_ds', 'token_source', 'platform_holds_card_data'],
        'SamplePreferences' => ['method_kinds', 'capture', 'card_authentication', 'reuse', 'channel', 'config_ids'],
        'SavePolicy' => ['rules', 'account_id', 'layout'],
        'SearchCheckoutSessions' => ['q', 'account_id'],
        'SearchParams' => ['account_id', 'category'],
        'SetProductFeature' => ['value', 'account_id', 'price_id'],
        'SimulateRouting' => ['sample', 'account_id', 'rules'],
        'SimulationSample' => ['amount_minor', 'currency', 'method', 'customer_country', 'installments', 'preferences', 'metadata', 'seed'],
        'SubscriptionItemInput' => ['price_id', 'quantity', 'metadata'],
        'TransformQuantityInput' => ['divide_by', 'round'],
        'TrialSettingsUpdate' => ['end_without_payment_method', 'reminder_days_before'],
        'UpdateAccount' => ['name', 'country', 'currency', 'timezone', 'metadata'],
        'UpdateAccountSettings' => ['changes', 'expected'],
        'UpdateBillingSettings' => ['account_id', 'collection', 'dunning', 'trial', 'renewal', 'proration', 'invoice', 'customer_emails'],
        'UpdateCheckoutAmount' => ['amount'],
        'UpdateCheckoutSession' => ['status', 'metadata'],
        'UpdateCustomer' => ['name', 'email', 'phone', 'country', 'metadata'],
        'UpdateCustomerAddress' => ['label', 'country', 'city', 'state', 'line1', 'line2', 'zip'],
        'UpdateDispute' => ['account_id', 'evidence', 'metadata', 'submit'],
        'UpdateFeature' => ['account_id', 'name', 'description', 'aggregation', 'metadata', 'type', 'meter_id'],
        'UpdateFeeRule' => ['method_key', 'installments', 'card_origin', 'currency', 'percent_bps', 'fixed_minor', 'fixed_currency'],
        'UpdateInvoice' => ['description', 'collection_behavior', 'metadata'],
        'UpdateInvoiceLine' => ['type', 'description', 'quantity', 'unit_amount', 'amount', 'currency', 'subscription_id', 'subscription_item_id', 'price_id', 'metadata'],
        'UpdateMeter' => ['account_id', 'display_name', 'status', 'event_name', 'aggregation', 'value_key', 'customer_key'],
        'UpdatePaymentLink' => ['name', 'status', 'currency', 'amount_mode', 'fixed_amount', 'customer_input_min', 'customer_input_max', 'customer_input_preset', 'collect_address', 'collect_phone', 'after_completion_type', 'after_completion_url', 'after_completion_message', 'expires_at', 'metadata'],
        'UpdatePaymentProviderConfig' => ['name', 'status', 'credentials', 'options', 'allowed_capabilities', 'metadata'],
        'UpdatePrice' => ['lookup_key', 'name', 'description', 'tax_behavior', 'meter_id', 'metadata'],
        'UpdateProduct' => ['lookup_key', 'name', 'default_price_id', 'description', 'category', 'images', 'marketing_features', 'package_dimensions', 'shippable', 'statement_descriptor', 'tax_code', 'unit_label', 'entitlement_priority', 'url', 'metadata'],
        'UpdateSubscription' => ['payment_method_id', 'metadata', 'collection_behavior', 'days_until_due'],
        'WalletInput' => ['brand', 'handle', 'cashtag'],
    ];

    private function __construct()
    {
    }
}
