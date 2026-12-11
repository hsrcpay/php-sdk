<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A custom field the hosted checkout of a link asks for.
 *
 * @property-read string $id Field id.
 * @property-read string $payment_link_id The payment link.
 * @property-read string $key Key of the value.
 * @property-read string $label Label shown to the payer.
 * @property-read string $type Input type. See `\Hsrcpay\Enum\CustomFieldType`.
 * @property-read bool $required Whether the payer must fill it in.
 * @property-read string|null $placeholder Placeholder text.
 * @property-read int $display_order Position in the form.
 */
final class PaymentLinkCustomField extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_link_id' => 'string',
        'key' => 'string',
        'label' => 'string',
        'type' => 'string',
        'required' => 'bool',
        'placeholder' => '?string',
        'display_order' => 'int',
    ];

    protected const REQUIRED = ['id', 'payment_link_id', 'key', 'label', 'type', 'required'];

    protected const DEFAULTS = [
        'display_order' => 0,
    ];
}
