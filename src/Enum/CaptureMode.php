<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a charge is captured.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CaptureMode
{
    /** The provider captures an authorization. */
    public const NATIVE = 'native';
    /** The platform emulates a separate capture. */
    public const EMULATED = 'emulated';
    /** No capture step. */
    public const NONE = 'none';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NATIVE, self::EMULATED, self::NONE];
    }
}
