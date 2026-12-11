<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\HsrcpayException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Exception\WebhookSignatureException;
use Hsrcpay\Webhook\WebhookSignature;
use PHPUnit\Framework\TestCase;

final class WebhookSignatureTest extends TestCase
{
    private const SECRET = 'whsec_test';

    public function testVerifiesTheBackendSignature(): void
    {
        $payload = '{"a":1}';
        // HMAC-SHA256 of the raw body keyed with the secret, as packages/core/webhook-delivery signs it.
        $signature = 'sha256='.hash_hmac('sha256', $payload, self::SECRET);

        self::assertTrue(WebhookSignature::verify($payload, $signature, self::SECRET));
        self::assertTrue(WebhookSignature::verify($payload, " {$signature}\n", self::SECRET));
        self::assertFalse(WebhookSignature::verify($payload.' ', $signature, self::SECRET));
        self::assertFalse(WebhookSignature::verify($payload, $signature, 'other'));
        self::assertFalse(WebhookSignature::verify($payload, hash_hmac('sha256', $payload, self::SECRET), self::SECRET));
        self::assertFalse(WebhookSignature::verify($payload, null, self::SECRET));
    }

    public function testRequiresASecret(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        WebhookSignature::verify('{}', 'sha256=x', '');
    }

    public function testConstructsTheEvent(): void
    {
        $payload = (string) json_encode([
            'id' => 'evt_1',
            'event' => 'payment.succeeded',
            'metadata' => ['accountId' => 'acc_1', 'subjectId' => 'pay_1', 'subjectType' => 'payment'],
            'createdAt' => '2026-01-01T00:00:00.000Z',
            'data' => ['object' => ['id' => 'pay_1']],
        ]);

        $event = WebhookSignature::constructEvent($payload, self::sign($payload), self::SECRET);

        self::assertSame('payment.succeeded', $event->event);
        self::assertSame('acc_1', $event->metadata->accountId);
        self::assertSame(['id' => 'pay_1'], $event->data->object);
        self::assertFalse($event->sandboxMode);
    }

    public function testRefusesABadSignature(): void
    {
        $this->expectException(WebhookSignatureException::class);
        WebhookSignature::constructEvent('{}', 'sha256=00', self::SECRET);
    }

    public function testRefusesNonJson(): void
    {
        $this->expectException(HsrcpayException::class);
        $this->expectExceptionMessage('Webhook payload is not valid JSON');
        WebhookSignature::constructEvent('nope', self::sign('nope'), self::SECRET);
    }

    public function testRefusesAnUnexpectedShape(): void
    {
        $payload = '{"id":"evt_1"}';

        try {
            WebhookSignature::constructEvent($payload, self::sign($payload), self::SECRET);
            self::fail('Expected ValidationException');
        } catch (ValidationException $error) {
            self::assertContains('event: required', $error->issues);
        }
    }

    private static function sign(string $payload): string
    {
        return 'sha256='.hash_hmac('sha256', $payload, self::SECRET);
    }
}
