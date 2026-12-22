<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Support;

use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;

final class TestClient
{
    public const SECRET_KEY = 'sk_test_123';
    public const PUBLISHABLE_KEY = 'pk_test_123';

    public static function secret(MockHttpClient $http, int $maxRetries = 2): HsrcpayClient
    {
        return new HsrcpayClient(self::SECRET_KEY, self::options($http, $maxRetries));
    }

    public static function publishable(MockHttpClient $http): HsrcpayPublicClient
    {
        return new HsrcpayPublicClient(self::PUBLISHABLE_KEY, self::options($http));
    }

    /**
     * @return array{base_url: string, max_retries: int, retry_delay: float, http_client: MockHttpClient}
     */
    public static function options(MockHttpClient $http, int $maxRetries = 2): array
    {
        return ['base_url' => 'https://api.test', 'max_retries' => $maxRetries, 'retry_delay' => 0.001, 'http_client' => $http];
    }
}
