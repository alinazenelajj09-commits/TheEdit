<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Personalization;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use theedit\content\domain\Article;
use theedit\personalization\business\PreferenceBasedStrategy;
use theedit\personalization\domain\Preference;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\tests\Support\Make;

/** score = 100 x matched weights / applicable weights, with 50 + 30 + 20. */
final class PreferenceBasedStrategyTest extends TestCase
{
    /** @return iterable<string, array{float, Article, list<Preference>}> */
    public static function scores(): iterable
    {
        $dryMid = Make::preferences(1, [Make::SKINCARE], SkinType::Dry, BudgetRange::Mid);
        $skincare = static fn (?SkinType $skin, ?BudgetRange $budget): Article
            => Make::article(category: Make::SKINCARE, skinType: $skin, budget: $budget);

        yield 'all three criteria match' => [100.0, $skincare(SkinType::Dry, BudgetRange::Mid), $dryMid];
        yield 'interest and skin type match, budget differs' => [80.0, $skincare(SkinType::Dry, BudgetRange::Luxury), $dryMid];
        yield 'interest and budget match, skin type differs' => [70.0, $skincare(SkinType::Oily, BudgetRange::Mid), $dryMid];
        yield 'only the interest matches' => [50.0, $skincare(SkinType::Oily, BudgetRange::Luxury), $dryMid];
        yield 'nothing matches' => [0.0, Make::article(category: Make::FASHION, budget: BudgetRange::Luxury), $dryMid];
        yield 'skin type is irrelevant for the article: 70 of 70' => [
            100.0,
            Make::article(category: Make::FASHION, budget: BudgetRange::Mid),
            Make::preferences(1, [Make::FASHION], SkinType::Dry, BudgetRange::Mid),
        ];
        yield 'skin type is irrelevant and budget differs: 50 of 70' => [
            71.43,
            Make::article(category: Make::FASHION, budget: BudgetRange::Luxury),
            Make::preferences(1, [Make::FASHION], SkinType::Dry, BudgetRange::Mid),
        ];
        yield 'an article for all skin types suits everyone' => [100.0, $skincare(SkinType::All, BudgetRange::Mid), $dryMid];
        yield 'criteria the reader left out do not count' => [
            100.0,
            $skincare(SkinType::Oily, BudgetRange::Luxury),
            Make::preferences(1, [Make::SKINCARE]),
        ];
        yield 'several interests count once' => [
            100.0,
            $skincare(SkinType::Dry, BudgetRange::Mid),
            Make::preferences(1, [Make::BEAUTY, Make::SKINCARE], SkinType::Dry, BudgetRange::Mid),
        ];
        yield 'no preferences' => [0.0, Make::article(), []];
    }

    /** @param list<Preference> $preferences */
    #[DataProvider('scores')]
    public function testScore(float $expected, Article $article, array $preferences): void
    {
        self::assertSame($expected, (new PreferenceBasedStrategy())->calculateScore($article, $preferences));
    }
}
