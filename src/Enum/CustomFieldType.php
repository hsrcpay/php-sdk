<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Input type of a custom field on the hosted checkout.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CustomFieldType
{
    /** Free text. */
    public const TEXT = 'TEXT';
    /** A number. */
    public const NUMBER = 'NUMBER';
    /** A choice from a list. */
    public const DROPDOWN = 'DROPDOWN';
    /** A checkbox. */
    public const CHECKBOX = 'CHECKBOX';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::TEXT, self::NUMBER, self::DROPDOWN, self::CHECKBOX];
    }
}
