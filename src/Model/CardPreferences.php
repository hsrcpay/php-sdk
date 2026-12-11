<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Card options of `PaymentPreferences`.
 *
 * @property-read string $authentication 3D Secure use: `automatic` (default), `required` or `off`. See
 * `\Hsrcpay\Enum\CardAuthentication`.
 */
final class CardPreferences extends HsrcpayObject
{
    protected const SCHEMA = [
        'authentication' => 'string',
    ];

    protected const DEFAULTS = [
        'authentication' => '',
    ];
}
