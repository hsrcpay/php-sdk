<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What the payer sees after paying.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AfterCompletionType
{
    /** The hosted confirmation page. */
    public const HOSTED_PAGE = 'HOSTED_PAGE';
    /** A custom message. */
    public const MESSAGE = 'MESSAGE';
    /** A redirect to a URL. */
    public const REDIRECT = 'REDIRECT';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::HOSTED_PAGE, self::MESSAGE, self::REDIRECT];
    }
}
