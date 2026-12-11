<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A validation finding of a rule list.
 *
 * @property-read string $path Path into the request body, for example `rules[2].then.configIds[0]`.
 * @property-read string $code Machine-readable code.
 * @property-read string $message Message.
 */
final class PolicyIssue extends HsrcpayObject
{
    protected const SCHEMA = [
        'path' => 'string',
        'code' => 'string',
        'message' => 'string',
    ];

    protected const REQUIRED = ['path', 'code', 'message'];
}
