<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * English text of a timeline entry.
 *
 * @property-read string $title Title.
 * @property-read string $description Description.
 */
final class TimelineText extends HsrcpayObject
{
    protected const SCHEMA = [
        'title' => 'string',
        'description' => 'string',
    ];

    protected const REQUIRED = ['title', 'description'];
}
