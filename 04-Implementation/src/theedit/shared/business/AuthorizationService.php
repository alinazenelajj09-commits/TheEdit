<?php

declare(strict_types=1);

namespace theedit\shared\business;

use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;

/**
 * Role and identity checks for both modules. The identity always comes from
 * the authenticated session, never from an identifier sent by the browser.
 */
class AuthorizationService
{
    public function __construct(private readonly AuthenticationService $authenticationService)
    {
    }

    public function requireEditor(): Editor
    {
        $user = $this->authenticationService->currentUser()
            ?? throw new AuthenticationRequiredException('Please sign in to continue.');

        return $user instanceof Editor
            ? $user
            : throw new AccessDeniedException('This area is reserved for the editorial team.');
    }

    /** @param int|null $readerId when given, it must be the signed-in reader */
    public function requireReader(?int $readerId = null): Reader
    {
        $user = $this->authenticationService->currentUser()
            ?? throw new AuthenticationRequiredException('Please sign in to continue.');
        if (!$user instanceof Reader) {
            throw new AccessDeniedException('This area belongs to reader accounts.');
        }
        if ($readerId !== null && $user->getUserId() !== $readerId) {
            throw new AccessDeniedException('These preferences and collections belong to another reader.');
        }

        return $user;
    }
}
