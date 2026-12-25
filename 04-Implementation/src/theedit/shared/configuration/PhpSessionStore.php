<?php

declare(strict_types=1);

namespace theedit\shared\configuration;

use theedit\shared\business\SessionStore;

/** The browser session. It starts on first use, with a cookie scripts cannot read. */
final class PhpSessionStore implements SessionStore
{
    public function __construct(private readonly string $cookiePath, private readonly bool $isSecure)
    {
    }

    public function get(string $key): mixed
    {
        $this->start();

        return $_SESSION[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->start();
        $_SESSION[$key] = $value;
    }

    public function remove(string $key): void
    {
        $this->start();
        unset($_SESSION[$key]);
    }

    public function regenerate(): void
    {
        $this->start();
        session_regenerate_id(true);
    }

    public function destroy(): void
    {
        $this->start();
        $_SESSION = [];
        session_regenerate_id(true);
    }

    private function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('the_edit_session');
        session_set_cookie_params([
            'path' => $this->cookiePath === '' ? '/' : $this->cookiePath,
            'secure' => $this->isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start(['use_strict_mode' => true, 'use_only_cookies' => true]);
    }
}
