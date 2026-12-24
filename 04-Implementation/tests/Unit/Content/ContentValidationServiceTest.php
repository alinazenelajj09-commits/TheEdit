<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Content;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use theedit\content\business\ContentValidationService;
use theedit\content\data\CategoryRepository;
use theedit\content\domain\Article;
use theedit\tests\Support\Make;

/** The editorial rules without a database: the category lookup is replaced by a stub (NFR08). */
final class ContentValidationServiceTest extends TestCase
{
    private ContentValidationService $service;

    protected function setUp(): void
    {
        $categories = $this->createStub(CategoryRepository::class);
        $categories->method('exists')->willReturnCallback(static fn (int $id): bool => $id === Make::BEAUTY);
        $this->service = new ContentValidationService($categories);
    }

    public function testACompleteArticleIsValid(): void
    {
        self::assertTrue($this->service->validateArticle(Make::article()));
    }

    /** @return iterable<string, array{Article, string}> */
    public static function invalidArticles(): iterable
    {
        yield 'title too short' => [Make::article(title: 'Hi'), 'title'];
        yield 'title only spaces' => [Make::article(title: '        '), 'title'];
        yield 'title too long' => [Make::article(title: str_repeat('a', 161)), 'title'];
        yield 'missing introduction' => [Make::article(excerpt: ''), 'excerpt'];
        yield 'missing content' => [Make::article(content: ''), 'content'];
        yield 'content too short' => [Make::article(content: str_repeat('a', 199)), 'content'];
        yield 'missing source' => [Make::article(source: ''), 'source'];
        yield 'broken web address' => [Make::article(source: 'https://'), 'source'];
        yield 'dangerous address' => [Make::article(source: 'javascript:alert(1)'), 'source'];
        yield 'unknown category' => [Make::article(category: 99), 'category'];
        yield 'image without description' => [Make::article(cover: 'beauty/brushes'), 'image_alt'];
    }

    #[DataProvider('invalidArticles')]
    public function testEachBrokenRuleIsReportedForItsField(Article $article, string $field): void
    {
        self::assertFalse($this->service->validateArticle($article));
        self::assertSame([$field], array_keys($this->service->findErrors($article)));
    }

    public function testTheLimitsThemselvesAreAccepted(): void
    {
        self::assertTrue($this->service->validateArticle(Make::article(
            title: str_repeat('ë', 160),
            content: str_repeat('ç', 200),
            source: 'https://example.com/story?id=1',
        )));
    }
}
