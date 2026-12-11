<?php

declare(strict_types=1);

namespace Hsrcpay\Webhook;

use Hsrcpay\Exception\HsrcpayException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Exception\WebhookSignatureException;
use Hsrcpay\Model\WebhookEvent;

/**
 * Verifies webhook deliveries.
 *
 * Every delivery carries `X-Hsrcpay-Signature: sha256=<hex>`: the lowercase hex HMAC-SHA256 of the raw request body,
 * keyed with the webhook secret. The scheme has no timestamp, so the SDK cannot limit replays: dedupe on the event
 * `id`.
 *
 * ```php
 * $event = WebhookSignature::constructEvent(
 *     file_get_contents('php://input'),
 *     $_SERVER['HTTP_X_HSRCPAY_SIGNATURE'] ?? null,
 *     $secret,
 * );
 * ```
 */
final class WebhookSignature
{
    /** Header that carries the signature of every delivery. */
    public const HEADER = 'X-Hsrcpay-Signature';

    private const PREFIX = 'sha256=';

    private function __construct()
    {
    }

    /**
     * Checks the signature of a delivery. Pass the body exactly as received, before any JSON parsing. Returns
     * `false` on a mismatch or a missing header. The comparison takes constant time.
     *
     * @throws \InvalidArgumentException when the secret is empty
     */
    public static function verify(string $payload, ?string $signature, string $secret): bool
    {
        if ('' === $secret) {
            throw new \InvalidArgumentException('secret is required');
        }
        if (null === $signature) {
            return false;
        }
        $expected = self::PREFIX.hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, trim($signature));
    }

    /**
     * Verifies the signature, then parses the body into a typed event envelope.
     *
     * @throws WebhookSignatureException on a bad signature
     * @throws HsrcpayException          when the body is not JSON
     * @throws ValidationException       when the body is not an event envelope
     */
    public static function constructEvent(string $payload, ?string $signature, string $secret): WebhookEvent
    {
        if (!self::verify($payload, $signature, $secret)) {
            throw new WebhookSignatureException('Webhook signature does not match the payload');
        }
        try {
            $data = json_decode($payload, true, 512, \JSON_THROW_ON_ERROR | \JSON_BIGINT_AS_STRING);
        } catch (\JsonException $error) {
            throw new HsrcpayException('Webhook payload is not valid JSON', 0, $error);
        }
        $issues = WebhookEvent::validate($data);
        if ([] !== $issues || !\is_array($data)) {
            throw new ValidationException('webhook event', [] !== $issues ? $issues : ['(root): expected an object']);
        }

        /** @var array<string, mixed> $data */
        return WebhookEvent::constructFrom($data);
    }
}
