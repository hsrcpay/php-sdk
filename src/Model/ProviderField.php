<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One credentials or options field of a provider.
 *
 * @property-read string $key Key of the field in `credentials` or `options`.
 * @property-read string $label Display name.
 * @property-read bool $secret Whether the value is a secret. Secret values are never returned.
 * @property-read bool $required Whether the field must be given.
 * @property-read string|null $help_text Help text for the field.
 * @property-read string|null $placeholder Example value.
 * @property-read int|null $order Display order.
 */
final class ProviderField extends HsrcpayObject
{
    protected const SCHEMA = [
        'key' => 'string',
        'label' => 'string',
        'secret' => 'bool',
        'required' => 'bool',
        'help_text' => '?string',
        'placeholder' => '?string',
        'order' => '?int',
    ];

    protected const REQUIRED = ['key', 'label'];

    protected const DEFAULTS = [
        'secret' => false,
        'required' => false,
    ];
}
