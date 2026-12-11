<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Something in a config that the current provider definition no longer accepts.
 *
 * @property-read string $path Path of the field, for example `credentials.api_key`.
 * @property-read string $code Machine-readable reason.
 * @property-read string $message Human-readable reason.
 */
final class DefinitionIssue extends HsrcpayObject
{
    protected const SCHEMA = [
        'path' => 'string',
        'code' => 'string',
        'message' => 'string',
    ];

    protected const REQUIRED = ['path', 'code', 'message'];
}
