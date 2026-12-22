<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\HsrcpayException;
use Hsrcpay\Exception\WebhookSignatureException;
use Hsrcpay\Webhook;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WebhookTest extends TestCase
{
    private const SECRET = 'whsec_test';

    public function testConstructsTheEvent(): void
    {
        $payload = '{"id":"evt_1","event":"payment.succeeded","data":{"object":{"id":"pay_1"}}}';

        $event = Webhook::constructEvent($payload, self::sign($payload), self::SECRET);

        self::assertSame('payment.succeeded', $event['event']);
        self::assertSame(['object' => ['id' => 'pay_1']], $event['data']);
    }

    public function testReadsTheHeaderFromAllHeadersDuringRotation(): void
    {
        $payload = '{"id":"evt_1"}';

        $event = Webhook::constructEvent($payload, ['x-hsrcpay-signature' => self::sign($payload)], ['whsec_new', self::SECRET]);

        self::assertSame('evt_1', $event['id']);
    }

    /**
     * @return iterable<string, array{string|null, string}>
     */
    public static function badSignatures(): iterable
    {
        yield 'missing' => [null, self::SECRET];
        yield 'wrong' => ['sha256=00', self::SECRET];
        yield 'other secret' => [self::sign('{}'), 'other'];
        yield 'no secret' => [self::sign('{}'), ''];
    }

    #[DataProvider('badSignatures')]
    public function testRefusesABadSignature(?string $signature, string $secret): void
    {
        $this->expectException(WebhookSignatureException::class);
        Webhook::constructEvent('{}', $signature, $secret);
    }

    public function testRefusesNonJson(): void
    {
        $this->expectException(HsrcpayException::class);
        $this->expectExceptionMessage('Webhook body is not valid JSON');
        Webhook::constructEvent('nope', self::sign('nope'), self::SECRET);
    }

    /** HMAC-SHA256 of the raw body keyed with the secret, as packages/core/webhook-delivery signs it. */
    private static function sign(string $payload): string
    {
        return 'sha256='.hash_hmac('sha256', $payload, self::SECRET);
    }
}
