<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * An inclusive range of BIN prefixes (digit strings).
 *
 * @property-read string $from First prefix.
 * @property-read string $to Last prefix.
 */
final class BinRange extends HsrcpayObject
{
    protected const SCHEMA = [
        'from' => 'string',
        'to' => 'string',
    ];

    protected const DEFAULTS = [
        'from' => '',
        'to' => '',
    ];
}
