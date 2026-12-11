<?php

declare(strict_types=1);

namespace Hsrcpay;

/**
 * Base of every model the API returns: an immutable, typed view over the decoded JSON.
 *
 * Fields are read as properties (`$payment->amount`) or array offsets (`$payment['amount']`). Nested objects are
 * hydrated into their model class, fields the API left out get the model's default (or `null`), and fields this
 * version of the SDK does not know yet stay readable. `toArray()` gives the data exactly as the API sent it.
 *
 * @implements \ArrayAccess<string, mixed>
 * @implements \IteratorAggregate<string, mixed>
 */
abstract class HsrcpayObject implements \ArrayAccess, \IteratorAggregate, \JsonSerializable, \Countable
{
    /**
     * Field types: `string`, `int`, `float`, `bool`, `mixed`, `map`, `intstr` (an integer the API may send as a
     * string: read as `int`, kept as the digit string when it does not fit), a model class name, or `list<...>` of those. A leading `?` allows `null`.
     *
     * @var array<string, string>
     */
    protected const SCHEMA = [];

    /** @var list<string> Fields the API always sends. */
    protected const REQUIRED = [];

    /** @var array<string, mixed> Values of fields the API may leave out. */
    protected const DEFAULTS = [];

    /** @var array<string, mixed> */
    private readonly array $values;

    /** @var array<string, mixed> */
    private readonly array $raw;

    /**
     * @param array<string, mixed> $data the decoded API object
     */
    final public function __construct(array $data = [])
    {
        $this->raw = $data;
        $values = $data;
        foreach (static::SCHEMA as $key => $type) {
            if (!\array_key_exists($key, $data) || null === $data[$key]) {
                $values[$key] = static::DEFAULTS[$key] ?? null;
                continue;
            }
            $values[$key] = self::hydrate($type, $data[$key]);
        }
        $this->values = $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function constructFrom(array $data): static
    {
        return new static($data);
    }

    /**
     * Checks `$data` against the model schema and returns the mismatches as `path: message` strings.
     *
     * @return list<string>
     */
    public static function validate(mixed $data, string $path = ''): array
    {
        if (!\is_array($data) || ([] !== $data && array_is_list($data))) {
            return [self::issuePath($path).': expected an object'];
        }
        $issues = [];
        foreach (static::REQUIRED as $key) {
            if (!\array_key_exists($key, $data)) {
                $issues[] = self::issuePath(self::join($path, $key)).': required';
            }
        }
        foreach (static::SCHEMA as $key => $type) {
            if (\array_key_exists($key, $data)) {
                $value = $data[$key];
                $nullable = null === $value && (str_starts_with($type, '?') || !\in_array($key, static::REQUIRED, true));
                if (!$nullable) {
                    array_push($issues, ...self::check($type, $value, self::join($path, $key)));
                }
            }
        }

        return $issues;
    }

    /**
     * The data exactly as the API sent it.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->raw;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->raw;
    }

    public function __get(string $name): mixed
    {
        return $this->values[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        return isset($this->values[$name]);
    }

    public function __set(string $name, mixed $value): void
    {
        throw new \LogicException(static::class.' is immutable');
    }

    public function __unset(string $name): void
    {
        throw new \LogicException(static::class.' is immutable');
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->values[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->values[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new \LogicException(static::class.' is immutable');
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new \LogicException(static::class.' is immutable');
    }

    /**
     * @return \ArrayIterator<string, mixed>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->values);
    }

    public function count(): int
    {
        return \count($this->values);
    }

    private static function hydrate(string $type, mixed $value): mixed
    {
        $type = ltrim($type, '?');
        if (str_starts_with($type, 'list<')) {
            if (!\is_array($value)) {
                return $value;
            }
            $inner = substr($type, 5, -1);

            return array_map(static fn (mixed $item): mixed => null === $item ? null : self::hydrate($inner, $item), $value);
        }
        if ('intstr' === $type) {
            if (!\is_string($value)) {
                return $value;
            }
            // Beyond PHP_INT_MAX the exact digits matter more than the type: keep the string.
            $int = filter_var(trim($value), \FILTER_VALIDATE_INT);

            return false === $int ? $value : $int;
        }
        $class = self::modelClass($type);
        if (null !== $class && \is_array($value)) {
            /** @var array<string, mixed> $value */
            return $class::constructFrom($value);
        }

        return $value;
    }

    /**
     * @return list<string>
     */
    private static function check(string $type, mixed $value, string $path): array
    {
        $type = ltrim($type, '?');
        if (str_starts_with($type, 'list<')) {
            if (!\is_array($value) || !array_is_list($value)) {
                return [self::issuePath($path).': expected a list'];
            }
            $inner = substr($type, 5, -1);
            $issues = [];
            foreach ($value as $index => $item) {
                if (null !== $item || !str_starts_with($inner, '?')) {
                    array_push($issues, ...self::check($inner, $item, $path.'.'.$index));
                }
            }

            return $issues;
        }
        $ok = match ($type) {
            'string' => \is_string($value),
            'int' => \is_int($value),
            'float' => \is_int($value) || \is_float($value),
            'bool' => \is_bool($value),
            'intstr' => \is_int($value) || (\is_string($value) && 1 === preg_match('/^\s*-?\d+\s*$/', $value)),
            'map' => \is_array($value) && ([] === $value || !array_is_list($value)),
            'mixed' => true,
            default => null,
        };
        if (null !== $ok) {
            return $ok ? [] : [self::issuePath($path).': expected '.$type];
        }
        $class = self::modelClass($type);

        return null === $class ? [] : $class::validate($value, $path);
    }

    /**
     * @return class-string<HsrcpayObject>|null
     */
    private static function modelClass(string $type): ?string
    {
        $class = 'Hsrcpay\\Model\\'.$type;

        return class_exists($class) && is_subclass_of($class, self::class) ? $class : null;
    }

    private static function join(string $path, string $key): string
    {
        return '' === $path ? $key : $path.'.'.$key;
    }

    private static function issuePath(string $path): string
    {
        return '' === $path ? '(root)' : $path;
    }
}
