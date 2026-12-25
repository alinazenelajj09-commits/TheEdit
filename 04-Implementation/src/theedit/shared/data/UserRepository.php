<?php

declare(strict_types=1);

namespace theedit\shared\data;

use DateTimeImmutable;
use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;
use theedit\shared\domain\User;
use theedit\shared\domain\UserRole;

/** Persists users together with their Reader or Editor part. */
class UserRepository
{
    private const SELECT = <<<'SQL'
        SELECT u.*, e.editor_name, e.specialization, e.biography, r.display_name, r.bio
        FROM users u
        LEFT JOIN editors e ON e.user_id = u.user_id
        LEFT JOIN readers r ON r.user_id = u.user_id
        SQL;

    public function __construct(private readonly Database $database)
    {
    }

    public function findById(int $userId): ?User
    {
        $row = $this->database->fetchOne(self::SELECT . ' WHERE u.user_id = :id', ['id' => $userId]);

        return $row === null ? null : $this->hydrate($row);
    }

    public function findByEmail(string $email): ?User
    {
        $row = $this->database->fetchOne(self::SELECT . ' WHERE u.email = :email', ['email' => $email]);

        return $row === null ? null : $this->hydrate($row);
    }

    public function save(User $user): User
    {
        return $this->database->transactional(function () use ($user): User {
            $userId = $this->database->insert(
                'INSERT INTO users (first_name, last_name, email, password_hash, role, registration_date)
                 VALUES (:first, :last, :email, :hash, :role, :registered)',
                [
                    'first' => $user->getFirstName(),
                    'last' => $user->getLastName(),
                    'email' => $user->getEmail(),
                    'hash' => $user->getPasswordHash(),
                    'role' => $user->getRole()->value,
                    'registered' => $user->getRegistrationDate()->format('Y-m-d H:i:s'),
                ],
            );

            if ($user instanceof Reader) {
                $this->database->run(
                    'INSERT INTO readers (user_id, display_name, bio) VALUES (:id, :name, :bio)',
                    ['id' => $userId, 'name' => $user->getDisplayName(), 'bio' => $user->getBio()],
                );
            } elseif ($user instanceof Editor) {
                $this->database->run(
                    'INSERT INTO editors (user_id, editor_name, specialization, biography)
                     VALUES (:id, :name, :specialization, :biography)',
                    [
                        'id' => $userId,
                        'name' => $user->getEditorName(),
                        'specialization' => $user->getSpecialization(),
                        'biography' => $user->getBiography(),
                    ],
                );
            }
            $user->assignId($userId);

            return $user;
        });
    }

    public function update(User $user): void
    {
        $this->database->transactional(function () use ($user): void {
            $this->database->run(
                'UPDATE users SET first_name = :first, last_name = :last, password_hash = :hash WHERE user_id = :id',
                [
                    'first' => $user->getFirstName(),
                    'last' => $user->getLastName(),
                    'hash' => $user->getPasswordHash(),
                    'id' => $user->getUserId(),
                ],
            );
            if ($user instanceof Reader) {
                $this->database->run(
                    'UPDATE readers SET display_name = :name, bio = :bio WHERE user_id = :id',
                    ['name' => $user->getDisplayName(), 'bio' => $user->getBio(), 'id' => $user->getUserId()],
                );
            }
        });
    }

    /** @param array<string, mixed> $row */
    private function hydrate(array $row): User
    {
        $registered = new DateTimeImmutable($row['registration_date']);

        return match (UserRole::from($row['role'])) {
            UserRole::Editor => new Editor(
                (int) $row['user_id'],
                $row['first_name'],
                $row['last_name'],
                $row['email'],
                $row['password_hash'],
                (string) $row['editor_name'],
                (string) $row['specialization'],
                (string) $row['biography'],
                $registered,
            ),
            UserRole::Reader => new Reader(
                (int) $row['user_id'],
                $row['first_name'],
                $row['last_name'],
                $row['email'],
                $row['password_hash'],
                (string) $row['display_name'],
                (string) $row['bio'],
                $registered,
            ),
        };
    }
}
