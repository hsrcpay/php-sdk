<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One search result.
 *
 * @property-read string $resource The category the hit belongs to. See `\Hsrcpay\Enum\SearchCategory`.
 * @property-read string|null $id Id of the resource. Payment providers have an `identifier` in `fields` instead.
 */
final class SearchHit extends HsrcpayObject
{
    protected const SCHEMA = [
        'resource' => 'string',
        'id' => '?string',
    ];

    protected const REQUIRED = ['resource'];
}
