<?php

declare(strict_types=1);

namespace theedit\tests\Feature;

use PHPUnit\Framework\Attributes\TestWith;
use theedit\shared\configuration\Application;
use theedit\shared\configuration\ComponentFactory;
use theedit\shared\domain\User;
use theedit\shared\presentation\CsrfGuard;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\tests\Support\DatabaseTestCase;
use theedit\tests\Support\Make;
use theedit\tests\Support\TestDatabase;

/** Complete requests: router, CSRF check, controllers, views and error pages. */
final class ApplicationTest extends DatabaseTestCase
{
    private function get(string $path, ?User $user = null, bool $json = false): Response
    {
        return (new Application(TestDatabase::configuration(), $this->visitor($user)))
            ->handle(new Request('GET', $path, wantsJson: $json));
    }

    /** @param array<string, mixed> $form */
    private function post(string $path, array $form, ComponentFactory $visitor, bool $withToken = true, bool $json = false): Response
    {
        if ($withToken) {
            $form[CsrfGuard::FIELD] = (new CsrfGuard($visitor->session()))->token();
        }

        return (new Application(TestDatabase::configuration(), $visitor))
            ->handle(new Request('POST', $path, form: $form, wantsJson: $json));
    }

    /** @return array<string, string> the fields of the article form */
    private static function articleForm(string $action): array
    {
        return [
            'title' => 'Notes from a Quiet Sunday',
            'excerpt' => 'A small introduction for the form.',
            'content' => str_repeat('A calm sentence for the reader. ', 10),
            'category_id' => (string) Make::BEAUTY,
            'source' => 'THE EDIT Editorial Team',
            'target_skin_type' => '',
            'budget_range' => 'mid',
            'cover_image' => '',
            'image_alt' => '',
            'action' => $action,
        ];
    }

    #[TestWith(['/'])]
    #[TestWith(['/discover'])]
    #[TestWith(['/category/beauty'])]
    #[TestWith(['/search'])]
    #[TestWith(['/about'])]
    #[TestWith(['/privacy'])]
    #[TestWith(['/login'])]
    #[TestWith(['/register'])]
    public function testPublicPagesOpenEvenWithoutAnyArticle(string $path): void
    {
        $response = $this->get($path);

        self::assertSame(200, $response->status);
        self::assertStringContainsString('</html>', $response->body);
    }

    #[TestWith(['/for-you'])]
    #[TestWith(['/collections'])]
    #[TestWith(['/preferences'])]
    #[TestWith(['/profile'])]
    #[TestWith(['/editor'])]
    #[TestWith(['/editor/articles/new'])]
    public function testPrivatePagesSendVisitorsToSignIn(string $path): void
    {
        $response = $this->get($path);

        self::assertSame(303, $response->status);
        self::assertSame('/login?return=' . rawurlencode($path), $response->headers['Location']);
    }

    public function testReadersAndEditorsSeeOnlyTheirOwnArea(): void
    {
        $reader = $this->createReader();
        $editor = $this->createEditor();

        self::assertSame(403, $this->get('/editor', $reader)->status);
        self::assertSame(200, $this->get('/editor', $editor)->status);
        self::assertSame(403, $this->get('/collections', $editor)->status);
        self::assertSame(200, $this->get('/collections', $reader)->status);
    }

    public function testUnknownAddressesGiveA404Page(): void
    {
        self::assertSame(404, $this->get('/nothing-here')->status);
        self::assertSame(404, $this->get('/article/nothing-here')->status);
        self::assertSame(404, $this->get('/category/nothing-here')->status);
    }

    public function testAFormWithoutItsTokenIsRefused(): void
    {
        $visitor = $this->visitor($this->createEditor());

        $response = $this->post('/editor/articles/new', self::articleForm('publish'), $visitor, withToken: false);

        self::assertSame(403, $response->status);
        self::assertSame([], $this->database()->fetchAll('SELECT article_id FROM articles'));
    }

    public function testTheEditorFormSavesAndPublishes(): void
    {
        $visitor = $this->visitor($this->createEditor());

        $response = $this->post('/editor/articles/new', self::articleForm('publish'), $visitor);

        self::assertSame(303, $response->status);
        self::assertStringContainsString('Notes from a Quiet Sunday', $this->get('/')->body);
        self::assertSame(200, $this->get('/article/notes-from-a-quiet-sunday')->status);
    }

    public function testInvalidInputStaysInTheFormAndIsEscaped(): void
    {
        $form = ['title' => '"><script>alert(1)</script>', 'content' => ''] + self::articleForm('save');

        $response = $this->post('/editor/articles/new', $form, $this->visitor($this->createEditor()));

        self::assertSame(422, $response->status);
        self::assertStringContainsString('&quot;&gt;&lt;script&gt;', $response->body);
        self::assertStringNotContainsString('<script>alert', $response->body);
    }

    public function testRegistrationIgnoresASubmittedRole(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Eve', 'last_name' => 'Reader', 'display_name' => 'Eve', 'email' => 'eve@example.test',
            'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD, 'role' => 'editor',
        ], $this->visitor());

        self::assertSame('/onboarding', $response->headers['Location'] ?? null);
        self::assertSame('reader', $this->database()->fetchOne('SELECT role FROM users')['role'] ?? null);
    }

    public function testSignInNeverRedirectsToAnotherWebsite(): void
    {
        $reader = $this->createReader();

        foreach (['https://evil.example', '//evil.example', '/\\evil.example'] as $address) {
            $response = $this->post('/login', [
                'email' => $reader->getEmail(), 'password' => self::PASSWORD, 'return' => $address,
            ], $this->visitor());

            self::assertSame(303, $response->status);
            self::assertStringNotContainsString('evil', $response->headers['Location']);
        }
    }

    public function testSearchSuggestionsAndSavingAnswerWithJson(): void
    {
        $articleId = $this->publish($this->createEditor(), Make::article(title: 'The Glossy Lip'));
        $visitor = $this->visitor($this->createReader());

        $search = (new Application(TestDatabase::configuration(), $this->visitor()))
            ->handle(new Request('GET', '/api/search', ['q' => 'glossy'], wantsJson: true));
        self::assertSame('The Glossy Lip', json_decode($search->body, true)['articles'][0]['title']);

        self::assertSame(200, $this->post("/save/$articleId", ['name' => 'Lips'], $visitor, json: true)->status);
        $list = json_decode((new Application(TestDatabase::configuration(), $visitor))
            ->handle(new Request('GET', "/save/$articleId", wantsJson: true))->body, true);
        self::assertSame(['Lips', 1, true], [
            $list['collections'][0]['name'], $list['collections'][0]['count'], $list['collections'][0]['contains'],
        ]);
        self::assertSame(401, $this->get("/save/$articleId", json: true)->status);
    }

    public function testTheSetupNeverTouchesADatabaseWithUsers(): void
    {
        $this->createReader();
        $visitor = $this->visitor();
        $form = [CsrfGuard::FIELD => (new CsrfGuard($visitor->session()))->token()];

        $response = (new Application(TestDatabase::configuration(), $visitor))
            ->handle(new Request('POST', '/setup', form: $form, isLocal: true));

        self::assertStringContainsString('already contains data', $response->body);
        self::assertCount(1, $this->database()->fetchAll('SELECT user_id FROM users'));
    }
}
