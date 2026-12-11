<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Value shape of a `config` feature.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class FeatureConfigKind
{
    /** Text. */
    public const STRING = 'string';
    /** Number. */
    public const NUMBER = 'number';
    /** True or false. */
    public const BOOLEAN = 'boolean';
    /** List of texts. */
    public const STRING_LIST = 'string_list';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::STRING, self::NUMBER, self::BOOLEAN, self::STRING_LIST];
    }
}
