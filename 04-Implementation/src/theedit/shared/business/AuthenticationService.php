<?php

declare(strict_types=1);

namespace theedit\shared\business;

use theedit\personalization\domain\Reader;
use theedit\shared\data\ConstraintViolationException;
use theedit\shared\data\UserRepository;
use theedit\shared\domain\User;

/** Registration, sign-in and the identity of the current session. */
class AuthenticationService
{
    private const SESSION_KEY = 'user_id';
    private const MINIMUM_PASSWORD_LENGTH = 8;
    /** bcrypt ignores everything after 72 bytes. */
    private const MAXIMUM_PASSWORD_BYTES = 72;

    private ?User $currentUser = null;

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly SessionStore $session,
    ) {
    }

    /** Public registration always creates a Reader; there is no role input. */
    public function register(
        string $firstName,
        string $lastName,
        string $displayName,
        string $email,
        string $password,
        string $passwordConfirmation,
    ): Reader {
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        $displayName = trim($displayName);
        $email = self::normalizeEmail($email);

        $errors = $this->findNameErrors($firstName, $lastName) + $this->findDisplayNameErrors($displayName);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 190) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif ($this->userRepository->findByEmail($email) !== null) {
            $errors['email'] = 'This email address already has an account.';
        }
        $errors += $this->findPasswordErrors($password, $passwordConfirmation);
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $reader = new Reader(
            null,
            $firstName,
            $lastName,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $displayName,
        );
        try {
            $this->userRepository->save($reader);
        } catch (ConstraintViolationException) {
            // Two simultaneous requests: the unique key decided.
            throw new ValidationException(['email' => 'This email address already has an account.']);
        }

        return $reader;
    }

    public function login(string $email, string $password): User
    {
        $user = $this->userRepository->findByEmail(self::normalizeEmail($email));
        // Always verify a hash, so the response time does not reveal which emails exist.
        $hash = $user?->getPasswordHash() ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        if (!password_verify($password, $hash) || $user === null) {
            throw new ValidationException(['login' => 'The email address or password is not correct.']);
        }

        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $user->changePasswordHash(password_hash($password, PASSWORD_DEFAULT));
            $this->userRepository->update($user);
        }
        $this->startSession($user);

        return $user;
    }

    public function startSession(User $user): void
    {
        $this->session->regenerate();
        $this->session->set(self::SESSION_KEY, $user->getUserId());
        $this->currentUser = $user;
    }

    public function logout(): void
    {
        $this->currentUser = null;
        $this->session->destroy();
    }

    public function currentUser(): ?User
    {
        if ($this->currentUser === null) {
            $userId = $this->session->get(self::SESSION_KEY);
            $this->currentUser = is_int($userId) ? $this->userRepository->findById($userId) : null;
        }

        return $this->currentUser;
    }

    public function updateReaderProfile(string $firstName, string $lastName, string $displayName, string $bio): void
    {
        $reader = $this->requireCurrentUser();
        if (!$reader instanceof Reader) {
            throw new AccessDeniedException('Only readers have a personal profile.');
        }
        [$firstName, $lastName, $displayName, $bio] = array_map('trim', [$firstName, $lastName, $displayName, $bio]);
        $errors = $this->findNameErrors($firstName, $lastName) + $this->findDisplayNameErrors($displayName);
        if (mb_strlen($bio) > 400) {
            $errors['bio'] = 'Keep your bio under 400 characters.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $reader->rename($firstName, $lastName);
        $reader->describeAs($displayName, $bio);
        $this->userRepository->update($reader);
    }

    public function changePassword(string $currentPassword, string $newPassword, string $confirmation): void
    {
        $user = $this->requireCurrentUser();
        $errors = [];
        if (!password_verify($currentPassword, $user->getPasswordHash())) {
            $errors['current_password'] = 'The current password is not correct.';
        }
        $errors += $this->findPasswordErrors($newPassword, $confirmation);
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $user->changePasswordHash(password_hash($newPassword, PASSWORD_DEFAULT));
        $this->userRepository->update($user);
        $this->session->regenerate();
    }

    private function requireCurrentUser(): User
    {
        return $this->currentUser() ?? throw new AuthenticationRequiredException('Please sign in first.');
    }

    private static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    /** @return array<string, string> */
    private function findNameErrors(string $firstName, string $lastName): array
    {
        $errors = [];
        if ($firstName === '' || mb_strlen($firstName) > 60) {
            $errors['first_name'] = 'Enter your first name.';
        }
        if ($lastName === '' || mb_strlen($lastName) > 60) {
            $errors['last_name'] = 'Enter your last name.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    private function findDisplayNameErrors(string $displayName): array
    {
        $length = mb_strlen($displayName);

        return $length < 2 || $length > 60
            ? ['display_name' => 'Choose a display name of 2 to 60 characters.']
            : [];
    }

    /** @return array<string, string> */
    private function findPasswordErrors(string $password, string $confirmation): array
    {
        if (mb_strlen($password) < self::MINIMUM_PASSWORD_LENGTH) {
            return ['password' => 'Use at least ' . self::MINIMUM_PASSWORD_LENGTH . ' characters.'];
        }
        if (strlen($password) > self::MAXIMUM_PASSWORD_BYTES) {
            return ['password' => 'This password is too long.'];
        }

        return $password === $confirmation ? [] : ['password_confirmation' => 'The two passwords do not match.'];
    }
}
