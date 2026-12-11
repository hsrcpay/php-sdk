<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Constraints of a setting value.
 *
 * @property-read float|null $min Smallest allowed number.
 * @property-read float|null $max Largest allowed number.
 * @property-read float|null $step Step between allowed numbers.
 * @property-read string|null $unit Unit of the number, for example `seconds`.
 * @property-read list<string>|null $options Allowed values of an enum setting.
 */
final class SettingSchema extends HsrcpayObject
{
    protected const SCHEMA = [
        'min' => '?float',
        'max' => '?float',
        'step' => '?float',
        'unit' => '?string',
        'options' => '?list<string>',
    ];
}
