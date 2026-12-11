<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Support;

/**
 * Wire-accurate sample payloads shared with the Node.js SDK test suite (`tests/fixtures/wire-fixtures.json`).
 */
final class Fixtures
{
    /** @var array<string, mixed>|null */
    private static ?array $all = null;

    /**
     * @return array<string, mixed>
     */
    public static function get(string $name): array
    {
        $value = self::all()[$name] ?? null;
        if (!\is_array($value)) {
            throw new \LogicException("Unknown fixture {$name}");
        }

        /** @var array<string, mixed> $value */
        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        if (null === self::$all) {
            $json = file_get_contents(__DIR__.'/../fixtures/wire-fixtures.json');
            if (false === $json) {
                throw new \LogicException('wire-fixtures.json is missing');
            }
            $decoded = json_decode($json, true, 512, \JSON_THROW_ON_ERROR);
            if (!\is_array($decoded)) {
                throw new \LogicException('wire-fixtures.json is not an object');
            }
            /** @var array<string, mixed> $decoded */
            self::$all = $decoded;
        }

        return self::$all;
    }
}
