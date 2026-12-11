<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Result of the last attempt to save a method for the customer.
 *
 * @property-read bool|null $requested Whether saving was asked for.
 * @property-read bool|null $affected Whether the method was saved.
 * @property-read bool|null $planned Whether saving is planned for later.
 * @property-read bool|null $failed Whether saving failed.
 * @property-read string|null $error Why saving failed.
 */
final class PaymentMethodSavePreference extends HsrcpayObject
{
    protected const SCHEMA = [
        'requested' => '?bool',
        'affected' => '?bool',
        'planned' => '?bool',
        'failed' => '?bool',
        'error' => '?string',
    ];
}
