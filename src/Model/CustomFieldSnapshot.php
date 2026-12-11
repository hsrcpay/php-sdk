<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A custom field the hosted checkout asks for.
 *
 * @property-read string $key Key of the value in `custom_fields_values`.
 * @property-read string $label Label shown to the payer.
 * @property-read string $type Input type. See `\Hsrcpay\Enum\CustomFieldType`.
 * @property-read bool $required Whether the payer must fill it in.
 * @property-read string|null $placeholder Placeholder text.
 * @property-read int|null $display_order Position in the form.
 */
final class CustomFieldSnapshot extends HsrcpayObject
{
    protected const SCHEMA = [
        'key' => 'string',
        'label' => 'string',
        'type' => 'string',
        'required' => 'bool',
        'placeholder' => '?string',
        'display_order' => '?int',
    ];

    protected const REQUIRED = ['key', 'label', 'type', 'required'];
}
