<?php

declare(strict_types=1);

namespace theedit\tests\Support;

use PHPUnit\Framework\TestCase;
use theedit\content\domain\Article;
use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;
use theedit\shared\configuration\ComponentFactory;
use theedit\shared\data\Database;
use theedit\shared\domain\User;

/** Starts every test with an empty test database that holds only three categories. */
abstract class DatabaseTestCase extends TestCase
{
    protected const PASSWORD = 'Correct-Horse-1';

    private int $people = 0;

    protected function setUp(): void
    {
        $database = $this->database();
        TestDatabase::empty($database->connection());
        foreach ([Make::BEAUTY, Make::SKINCARE, Make::FASHION] as $id) {
            $category = Make::category($id);
            $database->insert(
                'INSERT INTO categories (category_id, name, slug) VALUES (:id, :name, :slug)',
                ['id' => $id, 'name' => $category->getName(), 'slug' => $category->getSlug()],
            );
        }
    }

    protected function database(): Database
    {
        return $this->visitor()->database();
    }

    /** All services as one browser session sees them; signed in when a user is given. */
    protected function visitor(?User $user = null): ComponentFactory
    {
        $visitor = new ComponentFactory(TestDatabase::configuration(), new InMemorySession());
        if ($user !== null) {
            $visitor->authenticationService()->startSession($user);
        }

        return $visitor;
    }

    protected function createEditor(): Editor
    {
        $number = ++$this->people;
        $editor = new Editor(null, 'Edit', 'Or', "editor$number@example.test", $this->hash(), "Editor $number");
        $this->visitor()->userRepository()->save($editor);

        return $editor;
    }

    protected function createReader(): Reader
    {
        $number = ++$this->people;
        $reader = new Reader(null, 'Rea', 'Der', "reader$number@example.test", $this->hash(), "Reader $number");
        $this->visitor()->userRepository()->save($reader);

        return $reader;
    }

    /** Creates and publishes through the facade, exactly like the editor interface does. */
    protected function publish(Editor $editor, ?Article $article = null): int
    {
        $facade = $this->visitor($editor)->contentManagementFacade();
        $articleId = (int) $facade->createArticle($article ?? Make::article())->getArticleId();
        $facade->publishArticle($articleId);

        return $articleId;
    }

    protected function statusOf(int $articleId): string
    {
        return (string) $this->database()->fetchOne(
            'SELECT status FROM articles WHERE article_id = :id',
            ['id' => $articleId],
        )['status'];
    }

    /** A low cost keeps the suite fast; the real cost is covered by AuthenticationTest. */
    private function hash(): string
    {
        return password_hash(self::PASSWORD, PASSWORD_BCRYPT, ['cost' => 4]);
    }
}
