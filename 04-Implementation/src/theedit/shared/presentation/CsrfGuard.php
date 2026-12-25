<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\SessionStore;

/** Ties every state-changing request to a form that this session received. */
final readonly class CsrfGuard
{
    public const FIELD = '_token';

    public function __construct(private SessionStore $session)
    {
    }

    public function token(): string
    {
        $token = $this->session->get(self::FIELD);
        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            $this->session->set(self::FIELD, $token);
        }

        return $token;
    }

    public function check(Request $request): void
    {
        if ($request->method !== 'GET' && !hash_equals($this->token(), $request->text(self::FIELD))) {
            throw new AccessDeniedException('This form has expired. Go back, reload the page and try again.');
        }
    }
}
