<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A CSV export.
 *
 * @property-read string $type The exported dataset. See `\Hsrcpay\Enum\ReportType`.
 * @property-read string $filename Suggested file name.
 * @property-read string $content_type Media type of `content`, `text/csv`.
 * @property-read string $content The whole CSV document.
 * @property-read int $row_count Number of data rows.
 */
final class ReportExport extends HsrcpayObject
{
    protected const SCHEMA = [
        'type' => 'string',
        'filename' => 'string',
        'content_type' => 'string',
        'content' => 'string',
        'row_count' => 'int',
    ];

    protected const REQUIRED = ['type', 'filename', 'content_type', 'content', 'row_count'];
}
