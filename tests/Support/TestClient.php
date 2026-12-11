<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Support;

use Hsrcpay\ClientOptions;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;

final class TestClient
{
    public const SECRET_KEY = 'sk_test_123';
    public const PUBLISHABLE_KEY = 'pk_test_123';

    public static function secret(MockHttpClient $http, ?RecordingSleeper $sleeper = null, bool $validateResponses = true, int $maxRetries = 2): HsrcpayClient
    {
        return new HsrcpayClient(self::SECRET_KEY, self::options($http, $sleeper, $validateResponses, $maxRetries));
    }

    public static function publishable(MockHttpClient $http, ?RecordingSleeper $sleeper = null): HsrcpayPublicClient
    {
        return new HsrcpayPublicClient(self::PUBLISHABLE_KEY, self::options($http, $sleeper, true, 2));
    }

    public static function options(MockHttpClient $http, ?RecordingSleeper $sleeper, bool $validateResponses, int $maxRetries): ClientOptions
    {
        return new ClientOptions(
            baseUrl: 'https://api.test',
            maxRetries: $maxRetries,
            validateResponses: $validateResponses,
            httpClient: $http,
            sleeper: $sleeper ?? new RecordingSleeper(),
            random: static fn (): float => 0.5,
        );
    }
}
