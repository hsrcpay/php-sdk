<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Invoice numbering.
 *
 * @property-read string $number_prefix Prefix of sequential invoice numbers, for example `INV` gives `INV-000042`.
 */
final class InvoiceSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'number_prefix' => 'string',
    ];

    protected const REQUIRED = ['number_prefix'];
}
