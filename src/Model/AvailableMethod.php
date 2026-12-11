<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One payment method a payment can be paid with.
 *
 * @property-read string $method_key Method key, for example `card:visa` or `wallet:cash_app_pay`.
 * @property-read string $kind Kind of the method. See `\Hsrcpay\Enum\MethodKind`.
 * @property-read string $label Display name, for example `Cash App Pay`.
 * @property-read list<string> $customer_actions What the customer may have to do. See
 * `\Hsrcpay\Enum\CustomerAction`.
 * @property-read list<string>|null $customer_countries Customer countries (ISO 3166-1 alpha-2) the method is
 * limited to; null for any country.
 */
final class AvailableMethod extends HsrcpayObject
{
    protected const SCHEMA = [
        'method_key' => 'string',
        'kind' => 'string',
        'label' => 'string',
        'customer_actions' => 'list<string>',
        'customer_countries' => '?list<string>',
    ];

    protected const REQUIRED = ['method_key', 'kind', 'label'];

    protected const DEFAULTS = [
        'customer_actions' => [],
    ];
}
