<?php

declare(strict_types=1);

namespace theedit\tests\Integration;

use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;
use theedit\shared\business\AccessDeniedException;
use theedit\shared\business\AuthenticationRequiredException;
use theedit\shared\business\AuthenticationService;
use theedit\shared\business\ValidationException;
use theedit\shared\configuration\ComponentFactory;
use theedit\tests\Support\DatabaseTestCase;
use theedit\tests\Support\InMemorySession;
use theedit\tests\Support\Make;
use theedit\tests\Support\TestDatabase;

/** Shared functionality: registration, sign-in, sign-out and roles. */
final class AuthenticationTest extends DatabaseTestCase
{
    private function register(string $email = 'New.Reader@Example.test', string $password = self::PASSWORD): Reader
    {
        return $this->visitor()->authenticationService()->register('New', 'Reader', 'Newbie', $email, $password, $password);
    }

    public function testRegistrationCreatesAReaderWithAHashedPassword(): void
    {
        $reader = $this->register();

        $stored = $this->visitor()->userRepository()->findByEmail('new.reader@example.test');
        self::assertInstanceOf(Reader::class, $stored);
        self::assertSame($reader->getUserId(), $stored->getUserId());
        self::assertNotSame(self::PASSWORD, $stored->getPasswordHash());
        self::assertTrue(password_verify(self::PASSWORD, $stored->getPasswordHash()));
    }

    public function testAnEmailAddressIsRegisteredOnlyOnce(): void
    {
        $this->register();

        try {
            $this->register('new.reader@example.test');
            self::fail('An exception was expected.');
        } catch (ValidationException $exception) {
            self::assertArrayHasKey('email', $exception->getErrors());
        }
        self::assertCount(1, $this->database()->fetchAll('SELECT user_id FROM users'));
    }

    public function testRegistrationReportsEveryInvalidField(): void
    {
        try {
            $this->visitor()->authenticationService()->register('', '', 'x', 'not-an-email', 'short', 'short');
            self::fail('An exception was expected.');
        } catch (ValidationException $exception) {
            self::assertEqualsCanonicalizing(
                ['first_name', 'last_name', 'display_name', 'email', 'password'],
                array_keys($exception->getErrors()),
            );
        }
    }

    public function testLoginRecognisesReadersAndEditorsAndRenewsTheSession(): void
    {
        $reader = $this->createReader();
        $editor = $this->createEditor();
        $session = new InMemorySession();
        $service = (new ComponentFactory(TestDatabase::configuration(), $session))->authenticationService();

        self::assertInstanceOf(Reader::class, $service->login(strtoupper($reader->getEmail()), self::PASSWORD));
        self::assertSame(1, $session->regenerations);
        self::assertInstanceOf(Editor::class, $service->login($editor->getEmail(), self::PASSWORD));
        self::assertSame($editor->getUserId(), $service->currentUser()?->getUserId());
    }

    public function testWrongPasswordAndUnknownEmailGiveTheSameAnswer(): void
    {
        $reader = $this->createReader();
        $service = $this->visitor()->authenticationService();
        $messages = [];
        foreach ([[$reader->getEmail(), 'wrong-password'], ['nobody@example.test', self::PASSWORD]] as [$email, $password]) {
            try {
                $service->login($email, $password);
                self::fail('An exception was expected.');
            } catch (ValidationException $exception) {
                $messages[] = $exception->getMessage();
            }
        }

        self::assertSame($messages[0], $messages[1]);
        self::assertNull($service->currentUser());
    }

    public function testLogoutEndsAccess(): void
    {
        $visitor = $this->visitor($this->createReader());
        self::assertInstanceOf(Reader::class, $visitor->authorizationService()->requireReader());

        $visitor->authenticationService()->logout();

        self::assertNull($visitor->authenticationService()->currentUser());
        $this->expectException(AuthenticationRequiredException::class);
        $visitor->authorizationService()->requireReader();
    }

    public function testAReaderCannotUseEditorialOperations(): void
    {
        $facade = $this->visitor($this->createReader())->contentManagementFacade();

        $this->expectException(AccessDeniedException::class);

        $facade->createArticle(Make::article());
    }

    public function testAVisitorCannotUseEditorialOperations(): void
    {
        $this->expectException(AuthenticationRequiredException::class);

        $this->visitor()->contentManagementFacade()->getAllArticles();
    }

    public function testAnEditorHasNoReaderArea(): void
    {
        $editor = $this->createEditor();

        $this->expectException(AccessDeniedException::class);

        $this->visitor($editor)->authorizationService()->requireReader();
    }

    public function testOwnershipIsCheckedAgainstTheSession(): void
    {
        $reader = $this->createReader();
        $authorization = $this->visitor($reader)->authorizationService();
        self::assertSame($reader->getUserId(), $authorization->requireReader($reader->getUserId())->getUserId());

        $this->expectException(AccessDeniedException::class);

        $authorization->requireReader((int) $reader->getUserId() + 1);
    }

    public function testThePasswordChangesOnlyWithTheCurrentOne(): void
    {
        $reader = $this->createReader();
        $service = $this->visitor($reader)->authenticationService();
        try {
            $service->changePassword('wrong', 'Another-Horse-2', 'Another-Horse-2');
            self::fail('An exception was expected.');
        } catch (ValidationException $exception) {
            self::assertArrayHasKey('current_password', $exception->getErrors());
        }

        $service->changePassword(self::PASSWORD, 'Another-Horse-2', 'Another-Horse-2');

        self::assertInstanceOf(
            Reader::class,
            $this->visitor()->authenticationService()->login($reader->getEmail(), 'Another-Horse-2'),
        );
        self::assertInstanceOf(AuthenticationService::class, $service);
    }
}
