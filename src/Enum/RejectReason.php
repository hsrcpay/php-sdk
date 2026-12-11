<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why a config was left out of a plan.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class RejectReason
{
    /** The provider is disabled. */
    public const PROVIDER_DISABLED = 'provider_disabled';
    /** The provider is in maintenance. */
    public const PROVIDER_MAINTENANCE = 'provider_maintenance';
    /** The method is restricted. */
    public const METHOD_RESTRICTED = 'method_restricted';
    /** The method is not available in the account's country. */
    public const METHOD_NOT_AVAILABLE_IN_ACCOUNT_COUNTRY = 'method_not_available_in_account_country';
    /** The provider is not available in the account's country. */
    public const PROVIDER_NOT_AVAILABLE_IN_ACCOUNT_COUNTRY = 'provider_not_available_in_account_country';
    /** The config is disabled. */
    public const CONFIG_DISABLED = 'config_disabled';
    /** The config does not match the provider definition. */
    public const CONFIG_INVALID_AGAINST_DEFINITION = 'config_invalid_against_definition';
    /** The method kind was not requested. */
    public const METHOD_KIND_NOT_REQUESTED = 'method_kind_not_requested';
    /** The provider does not support the method. */
    public const METHOD_NOT_SUPPORTED = 'method_not_supported';
    /** The config does not allow the method. */
    public const METHOD_NOT_ALLOWED = 'method_not_allowed';
    /** No network of the card is accepted. */
    public const NO_ACCEPTANCE_NETWORK = 'no_acceptance_network';
    /** The currency is not supported. */
    public const CURRENCY_NOT_SUPPORTED = 'currency_not_supported';
    /** The customer country is not supported. */
    public const CUSTOMER_COUNTRY_NOT_SUPPORTED = 'customer_country_not_supported';
    /** The amount is out of range. */
    public const AMOUNT_OUT_OF_RANGE = 'amount_out_of_range';
    /** The capture mode is not supported. */
    public const CAPTURE_MODE_NOT_SUPPORTED = 'capture_mode_not_supported';
    /** The POS has no 3D Secure. */
    public const POS_NO_THREE_DS = 'pos_no_three_ds';
    /** The POS has no non-3D Secure. */
    public const POS_NO_NON_THREE_DS = 'pos_no_non_three_ds';
    /** The contract has no 3D Secure. */
    public const CONTRACT_NO_THREE_DS = 'contract_no_three_ds';
    /** The contract has no non-3D Secure. */
    public const CONTRACT_NO_NON_THREE_DS = 'contract_no_non_three_ds';
    /** The card is not enrolled in 3D Secure. */
    public const CARD_NOT_ENROLLED = 'card_not_enrolled';
    /** The issuer requires 3D Secure. */
    public const ISSUER_REQUIRES_THREE_DS = 'issuer_requires_three_ds';
    /** The request requires 3D Secure. */
    public const REQUEST_REQUIRES_THREE_DS = 'request_requires_three_ds';
    /** The contract allows hosted flows only. */
    public const CONTRACT_HOSTED_FLOWS_ONLY = 'contract_hosted_flows_only';
    /** The POS has no hosted flow. */
    public const POS_NO_HOSTED_FLOW = 'pos_no_hosted_flow';
    /** The contract has no hosted flow. */
    public const CONTRACT_NO_HOSTED_FLOW = 'contract_no_hosted_flow';
    /** Installments are not supported. */
    public const INSTALLMENTS_NOT_SUPPORTED = 'installments_not_supported';
    /** Installments need a domestic card. */
    public const INSTALLMENTS_REQUIRES_DOMESTIC_CARD = 'installments_requires_domestic_card';
    /** Reuse is not supported. */
    public const REUSE_NOT_SUPPORTED = 'reuse_not_supported';
    /** No provider token for the saved method. */
    public const NO_PROVIDER_TOKEN = 'no_provider_token';
    /** A pinned config was not found. */
    public const PINNED_CONFIG_NOT_FOUND = 'pinned_config_not_found';
    /** Other configs were pinned. */
    public const NOT_PINNED = 'not_pinned';
    /** A retry needs a customer. */
    public const RETRY_REQUIRES_CUSTOMER = 'retry_requires_customer';
    /** The plan already has the most candidates allowed. */
    public const MAX_CANDIDATES_EXCEEDED = 'max_candidates_exceeded';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PROVIDER_DISABLED, self::PROVIDER_MAINTENANCE, self::METHOD_RESTRICTED, self::METHOD_NOT_AVAILABLE_IN_ACCOUNT_COUNTRY, self::PROVIDER_NOT_AVAILABLE_IN_ACCOUNT_COUNTRY, self::CONFIG_DISABLED, self::CONFIG_INVALID_AGAINST_DEFINITION, self::METHOD_KIND_NOT_REQUESTED, self::METHOD_NOT_SUPPORTED, self::METHOD_NOT_ALLOWED, self::NO_ACCEPTANCE_NETWORK, self::CURRENCY_NOT_SUPPORTED, self::CUSTOMER_COUNTRY_NOT_SUPPORTED, self::AMOUNT_OUT_OF_RANGE, self::CAPTURE_MODE_NOT_SUPPORTED, self::POS_NO_THREE_DS, self::POS_NO_NON_THREE_DS, self::CONTRACT_NO_THREE_DS, self::CONTRACT_NO_NON_THREE_DS, self::CARD_NOT_ENROLLED, self::ISSUER_REQUIRES_THREE_DS, self::REQUEST_REQUIRES_THREE_DS, self::CONTRACT_HOSTED_FLOWS_ONLY, self::POS_NO_HOSTED_FLOW, self::CONTRACT_NO_HOSTED_FLOW, self::INSTALLMENTS_NOT_SUPPORTED, self::INSTALLMENTS_REQUIRES_DOMESTIC_CARD, self::REUSE_NOT_SUPPORTED, self::NO_PROVIDER_TOKEN, self::PINNED_CONFIG_NOT_FOUND, self::NOT_PINNED, self::RETRY_REQUIRES_CUSTOMER, self::MAX_CANDIDATES_EXCEEDED];
    }
}
