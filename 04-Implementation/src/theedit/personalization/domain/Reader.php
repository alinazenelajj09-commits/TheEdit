<?php

declare(strict_types=1);

namespace theedit\personalization\domain;

use DateTimeImmutable;
use theedit\shared\domain\User;
use theedit\shared\domain\UserRole;

/** A registered person who receives personalized content. */
class Reader extends User
{
    public function __construct(
        ?int $userId,
        string $firstName,
        string $lastName,
        string $email,
        string $passwordHash,
        private string $displayName,
        private string $bio = '',
        DateTimeImmutable $registrationDate = new DateTimeImmutable(),
    ) {
        parent::__construct($userId, $firstName, $lastName, $email, $passwordHash, $registrationDate);
    }

    public function getRole(): UserRole
    {
        return UserRole::Reader;
    }

    public function getPublicName(): string
    {
        return $this->displayName;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function describeAs(string $displayName, string $bio): void
    {
        $this->displayName = $displayName;
        $this->bio = $bio;
    }
}
