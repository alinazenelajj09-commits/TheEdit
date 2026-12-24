<?php

declare(strict_types=1);

namespace theedit\content\domain;

use DateTimeImmutable;
use theedit\shared\domain\User;
use theedit\shared\domain\UserRole;

/** An authorized content editor. */
class Editor extends User
{
    public function __construct(
        ?int $userId,
        string $firstName,
        string $lastName,
        string $email,
        string $passwordHash,
        private string $editorName,
        private string $specialization = '',
        private string $biography = '',
        DateTimeImmutable $registrationDate = new DateTimeImmutable(),
    ) {
        parent::__construct($userId, $firstName, $lastName, $email, $passwordHash, $registrationDate);
    }

    public function getRole(): UserRole
    {
        return UserRole::Editor;
    }

    public function getPublicName(): string
    {
        return $this->editorName;
    }

    public function getEditorName(): string
    {
        return $this->editorName;
    }

    public function getSpecialization(): string
    {
        return $this->specialization;
    }

    public function getBiography(): string
    {
        return $this->biography;
    }
}
