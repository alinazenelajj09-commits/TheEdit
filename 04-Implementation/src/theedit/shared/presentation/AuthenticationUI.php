<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;
use theedit\shared\business\AuthenticationService;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\ValidationException;

/** Registration, sign-in, sign-out, profile and account settings. */
class AuthenticationUI
{
    public function __construct(
        private readonly AuthenticationService $authenticationService,
        private readonly AuthorizationService $authorizationService,
        private readonly View $view,
    ) {
    }

    public function showLogin(Request $request): Response
    {
        if ($this->authenticationService->currentUser() !== null) {
            return $this->redirectHome();
        }

        return $this->loginPage(self::localPath($request->queryText('return')), '', []);
    }

    public function login(Request $request): Response
    {
        $return = self::localPath($request->text('return'));
        try {
            $user = $this->authenticationService->login($request->text('email'), $request->text('password'));
        } catch (ValidationException $exception) {
            return $this->loginPage($return, $request->text('email'), $exception->getErrors(), 422);
        }

        return $return !== '' ? Response::redirect($this->view->url($return)) : $this->redirectHome($user instanceof Editor);
    }

    public function showRegistration(Request $request): Response
    {
        if ($this->authenticationService->currentUser() !== null) {
            return $this->redirectHome();
        }

        return $this->registrationPage([], []);
    }

    public function register(Request $request): Response
    {
        try {
            $reader = $this->authenticationService->register(
                $request->text('first_name'),
                $request->text('last_name'),
                $request->text('display_name'),
                $request->text('email'),
                $request->text('password'),
                $request->text('password_confirmation'),
            );
        } catch (ValidationException $exception) {
            return $this->registrationPage($request->form, $exception->getErrors(), 422);
        }
        $this->authenticationService->startSession($reader);

        return Response::redirect($this->view->url('/onboarding'));
    }

    public function logout(Request $request): Response
    {
        $this->authenticationService->logout();

        return Response::redirect($this->view->url('/'));
    }

    public function showAccount(Request $request): Response
    {
        return $this->accountPage($this->authorizationService->requireReader(), []);
    }

    public function updateAccount(Request $request): Response
    {
        $reader = $this->authorizationService->requireReader();
        try {
            $this->authenticationService->updateReaderProfile(
                $request->text('first_name'),
                $request->text('last_name'),
                $request->text('display_name'),
                $request->text('bio'),
            );
        } catch (ValidationException $exception) {
            return $this->accountPage($reader, $exception->getErrors(), 422);
        }
        $this->view->flash('Your details are saved.');

        return Response::redirect($this->view->url('/account'));
    }

    public function changePassword(Request $request): Response
    {
        $reader = $this->authorizationService->requireReader();
        try {
            $this->authenticationService->changePassword(
                $request->text('current_password'),
                $request->text('password'),
                $request->text('password_confirmation'),
            );
        } catch (ValidationException $exception) {
            return $this->accountPage($reader, $exception->getErrors(), 422);
        }
        $this->view->flash('Your password is changed.');

        return Response::redirect($this->view->url('/account'));
    }

    /** Accepts only a path inside this application, so a link cannot lead elsewhere after sign-in. */
    private static function localPath(string $path): string
    {
        return preg_match('#^/(?![/\\\\])[A-Za-z0-9/_.?=&%+-]*$#', $path) === 1 ? $path : '';
    }

    private function redirectHome(?bool $isEditor = null): Response
    {
        $isEditor ??= $this->authenticationService->currentUser() instanceof Editor;

        return Response::redirect($this->view->url($isEditor ? '/editor' : '/'));
    }

    /** @param array<string, string> $errors */
    private function loginPage(string $return, string $email, array $errors, int $status = 200): Response
    {
        return $this->view->page('authentication/login', [
            'title' => 'Sign in',
            'return' => $return,
            'email' => $email,
            'errors' => $errors,
        ], 'authentication', $status);
    }

    /**
     * @param array<string, mixed> $values
     * @param array<string, string> $errors
     */
    private function registrationPage(array $values, array $errors, int $status = 200): Response
    {
        return $this->view->page('authentication/register', [
            'title' => 'Create your account',
            'values' => array_filter($values, 'is_string'),
            'errors' => $errors,
        ], 'authentication', $status);
    }

    /** @param array<string, string> $errors */
    private function accountPage(Reader $reader, array $errors, int $status = 200): Response
    {
        return $this->view->page('authentication/account', [
            'title' => 'Account settings',
            'reader' => $reader,
            'errors' => $errors,
        ], 'site', $status);
    }
}
