<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Content;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use theedit\content\domain\ArticleStatus;
use theedit\content\domain\InvalidStatusTransition;
use theedit\tests\Support\Make;

final class ArticleStatusTest extends TestCase
{
    /** @return iterable<string, array{ArticleStatus, ArticleStatus, bool}> */
    public static function transitions(): iterable
    {
        $allowed = [
            'draft' => ['under_validation', 'deleted'],
            'under_validation' => ['validated', 'draft', 'unpublished'],
            'validated' => ['published', 'draft', 'unpublished'],
            'published' => ['unpublished'],
            'unpublished' => ['under_validation', 'deleted'],
            'deleted' => [],
        ];
        foreach (ArticleStatus::cases() as $from) {
            foreach (ArticleStatus::cases() as $to) {
                yield "$from->value to $to->value" => [$from, $to, in_array($to->value, $allowed[$from->value], true)];
            }
        }
    }

    #[DataProvider('transitions')]
    public function testOnlyDocumentedTransitionsAreAllowed(ArticleStatus $from, ArticleStatus $to, bool $isAllowed): void
    {
        $article = Make::article(status: $from);
        if (!$isAllowed) {
            $this->expectException(InvalidStatusTransition::class);
        }

        $article->transitionTo($to);

        self::assertSame($to, $article->getStatus());
    }
}
