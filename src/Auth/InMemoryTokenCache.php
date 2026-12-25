<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Auth;

use DateInterval;
use Override;
use Psr\SimpleCache\CacheInterface;

/**
 * @internal The nullable/default signatures on `get`/`getMultiple`/`set`/`setMultiple`
 */
final class InMemoryTokenCache implements CacheInterface
{
    /**
     * @var array<string, mixed>
     */
    private array $values = [];

    #[Override]
    public function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->values) ? $this->values[$key] : $default;
    }

    #[Override]
    public function set(string $key, mixed $value, DateInterval|int|null $ttl = null): bool
    {
        $this->values[$key] = $value;

        return true;
    }

    #[Override]
    public function delete(string $key): bool
    {
        if (! array_key_exists($key, $this->values)) {
            return false;
        }

        unset($this->values[$key]);

        return true;
    }

    #[Override]
    public function clear(): bool
    {
        $this->values = [];

        return true;
    }

    /**
     * @param iterable<string> $keys
     *
     * @return iterable<string, mixed>
     */
    #[Override]
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $out = [];
        foreach ($keys as $key) {
            $out[$key] = array_key_exists($key, $this->values) ? $this->values[$key] : $default;
        }

        return $out;
    }

    /**
     * @param iterable<mixed, mixed> $values
     */
    #[Override]
    public function setMultiple(iterable $values, DateInterval|int|null $ttl = null): bool
    {
        /**
         * @var mixed $value
         */
        foreach ($values as $key => $value) {
            if (! is_string($key) && ! is_int($key)) {
                continue;
            }
            $this->values[(string) $key] = $value;
        }

        return true;
    }

    /**
     * @param iterable<string> $keys
     */
    #[Override]
    public function deleteMultiple(iterable $keys): bool
    {
        foreach ($keys as $key) {
            unset($this->values[$key]);
        }

        return true;
    }

    #[Override]
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->values);
    }
}
