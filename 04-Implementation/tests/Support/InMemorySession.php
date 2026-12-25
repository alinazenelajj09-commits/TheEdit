<?php

declare(strict_types=1);

namespace theedit\tests\Support;

use theedit\shared\business\SessionStore;

/** A session without a browser: one object is one visitor. */
final class InMemorySession implements SessionStore
{
    /** @var array<string, mixed> */
    private array $values = [];
    public int $regenerations = 0;

    public function get(string $key): mixed
    {
        return $this->values[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($this->values[$key]);
    }

    public function regenerate(): void
    {
        $this->regenerations++;
    }

    public function destroy(): void
    {
        $this->values = [];
    }
}
