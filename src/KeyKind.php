<?php

declare(strict_types=1);

namespace Hsrcpay;

enum KeyKind: string
{
    /** `sk_live_...` / `sk_test_...`: the full account API. Server-side only. */
    case Secret = 'secret';
    /** `pk_live_...` / `pk_test_...`: the hosted checkout flow only. Safe to ship to browsers and apps. */
    case Publishable = 'publishable';

    /** The API recognises a key by `sk_` or `pk_` appearing within its first 32 characters. */
    private const PREFIX_WINDOW = 32;

    public static function detect(string $apiKey): ?self
    {
        $head = substr($apiKey, 0, self::PREFIX_WINDOW);
        if (str_contains($head, 'sk_')) {
            return self::Secret;
        }
        if (str_contains($head, 'pk_')) {
            return self::Publishable;
        }

        return null;
    }

    /** Sandbox keys carry `_test_`; the API resolves the sandbox from the key itself. */
    public static function isTestKey(string $apiKey): bool
    {
        return str_contains($apiKey, '_test_');
    }
}
