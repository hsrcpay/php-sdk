<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One method a fee rule can match.
 *
 * @property-read string $method_key Method key, for example `card:visa`.
 * @property-read string $label Readable name.
 * @property-read string $kind Kind of the method. See `\Hsrcpay\Enum\MethodKind`.
 * @property-read bool $supports_installments Whether the method offers installments.
 * @property-read list<int> $installment_counts Installment counts the method offers.
 * @property-read bool $card_origin_applicable Whether `card_origin` applies to the method.
 */
final class FeeRuleMethodOption extends HsrcpayObject
{
    protected const SCHEMA = [
        'method_key' => 'string',
        'label' => 'string',
        'kind' => 'string',
        'supports_installments' => 'bool',
        'installment_counts' => 'list<int>',
        'card_origin_applicable' => 'bool',
    ];

    protected const REQUIRED = ['method_key', 'label', 'kind'];

    protected const DEFAULTS = [
        'supports_installments' => false,
        'installment_counts' => [],
        'card_origin_applicable' => false,
    ];
}
