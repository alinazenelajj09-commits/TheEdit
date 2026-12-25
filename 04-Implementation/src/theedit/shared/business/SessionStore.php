<?php

declare(strict_types=1);

namespace theedit\shared\business;

/** What the business layer needs from a session; tests use an in-memory version. */
interface SessionStore
{
    public function get(string $key): mixed;

    public function set(string $key, mixed $value): void;

    public function remove(string $key): void;

    /** Issues a new session id, which prevents session fixation. */
    public function regenerate(): void;

    public function destroy(): void;
}
