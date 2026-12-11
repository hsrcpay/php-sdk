<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Result of one ingested event.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MeterEventIngestStatus
{
    /** Stored and queued for processing. */
    public const ACCEPTED = 'accepted';
    /** An event with the same `identifier` is already stored; not counted again. */
    public const DUPLICATE = 'duplicate';
    /** Not stored; see `error`. */
    public const INVALID = 'invalid';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACCEPTED, self::DUPLICATE, self::INVALID];
    }
}
