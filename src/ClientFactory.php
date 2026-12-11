<?php

declare(strict_types=1);

namespace Hsrcpay;

use Hsrcpay\Http\HttpClient;

/**
 * @internal
 */
final class ClientFactory
{
    private function __construct()
    {
    }

    /**
     * Checks the key kind, then builds the HTTP client.
     *
     * @throws \InvalidArgumentException on a missing key or a key of the wrong kind
     */
    public static function http(string $apiKey, KeyKind $expected, ClientOptions $options, string $clientName): HttpClient
    {
        $key = trim($apiKey);
        if ('' === $key) {
            throw new \InvalidArgumentException('apiKey is required');
        }
        $kind = KeyKind::detect($key);
        if (KeyKind::Secret === $expected) {
            if (KeyKind::Publishable === $kind) {
                throw new \InvalidArgumentException("{$clientName} needs a secret key (sk_...). This is a publishable key: use HsrcpayPublicClient.");
            }
            if (null === $kind) {
                throw new \InvalidArgumentException("{$clientName} needs a secret API key (sk_live_... or sk_test_...)");
            }
        } else {
            if (KeyKind::Secret === $kind) {
                throw new \InvalidArgumentException("{$clientName} needs a publishable key (pk_...). Never use a secret key (sk_...) in client-side code.");
            }
            if (null === $kind) {
                throw new \InvalidArgumentException("{$clientName} needs a publishable API key (pk_live_... or pk_test_...)");
            }
        }

        return new HttpClient($key, $options, \sprintf('hsrcpay-php/%s PHP/%s', Version::SDK_VERSION, \PHP_VERSION));
    }
}
