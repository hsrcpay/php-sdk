<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a payment asks for. Every field is optional. On `create` it sets the payment's preferences; on `confirm` it
 * overrides them for that confirm, and the fields left out keep the payment's value. Also read back on
 * `Payment::preferences`.
 *
 * @property-read list<string>|null $methodKinds Allowed method kinds; unset means every kind the account can use.
 * See `\Hsrcpay\Enum\MethodKind`.
 * @property-read string|null $capture `automatic` (default) captures on success, `manual` only authorizes.
 * Installments need `automatic`. See `\Hsrcpay\Enum\CaptureMethod`.
 * @property-read CardPreferences|null $card Card options.
 * @property-read string|null $reuse Who initiates a payment with a saved method. See `\Hsrcpay\Enum\Reuse`.
 * @property-read string|null $channel Where the customer pays; picks a redirect or a QR code for wallets. See
 * `\Hsrcpay\Enum\Channel`.
 * @property-read list<string>|null $configIds Pins these provider configs, in order; the routing policy is skipped.
 */
final class PaymentPreferences extends HsrcpayObject
{
    protected const SCHEMA = [
        'methodKinds' => '?list<string>',
        'capture' => '?string',
        'card' => '?CardPreferences',
        'reuse' => '?string',
        'channel' => '?string',
        'configIds' => '?list<string>',
    ];
}
