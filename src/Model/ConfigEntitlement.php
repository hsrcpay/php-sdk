<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Value of a `config` feature.
 *
 * @property-read mixed $value A text, number, boolean or list of texts, matching the feature's `config_kind`.
 */
final class ConfigEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'value' => 'mixed',
    ];

    protected const REQUIRED = ['value'];
}
