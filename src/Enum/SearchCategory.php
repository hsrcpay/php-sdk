<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What a search looks through.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SearchCategory
{
    /** Customers. */
    public const CUSTOMER = 'customer';
    /** The account itself. */
    public const ACCOUNT = 'account';
    /** Payment providers of the catalog. */
    public const PAYMENT_PROVIDER = 'payment_provider';
    /** Routing plans. */
    public const ROUTING_PLAN = 'routing_plan';
    /** Members of the account. Not open to API keys. */
    public const ACCOUNT_MEMBERSHIP = 'account_membership';
    /** API keys of the account. Not open to API keys. */
    public const API_KEY = 'api_key';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CUSTOMER, self::ACCOUNT, self::PAYMENT_PROVIDER, self::ROUTING_PLAN, self::ACCOUNT_MEMBERSHIP, self::API_KEY];
    }
}
