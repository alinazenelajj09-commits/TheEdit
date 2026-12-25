<?php

declare(strict_types=1);

namespace theedit\shared\domain;

use DateTimeImmutable;

/**
 * Common identity of every registered person. Editor and Reader inherit from it.
 *
 * passwordHash is an implementation-level attribute; the role is not stored as
 * a free value but answered polymorphically by each subclass.
 */
abstract class User
{
    public function __construct(
        private ?int $userId,
        private string $firstName,
        private string $lastName,
        private string $email,
        private string $passwordHash,
        private DateTimeImmutable $registrationDate = new DateTimeImmutable(),
    ) {
    }

    abstract public function getRole(): UserRole;

    /** The name shown in the interface; each subclass decides which one. */
    abstract public function getPublicName(): string;

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function assignId(int $userId): void
    {
        if ($this->userId !== null) {
            throw new \LogicException('The user already has an identifier.');
        }
        $this->userId = $userId;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function rename(string $firstName, string $lastName): void
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function changePasswordHash(string $passwordHash): void
    {
        $this->passwordHash = $passwordHash;
    }

    public function getRegistrationDate(): DateTimeImmutable
    {
        return $this->registrationDate;
    }
}
