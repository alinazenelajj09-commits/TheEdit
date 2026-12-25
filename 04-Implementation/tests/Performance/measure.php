<?php

declare(strict_types=1);

/**
 * NFR01 / QS01: php tests/Performance/measure.php
 *
 * Fills the dedicated test database with 1,000 published articles and measures
 * complete application requests (router, business logic, database and HTML),
 * without the network and without the time the browser needs to draw the page.
 */

use theedit\content\domain\Editor;
use theedit\personalization\domain\Reader;
use theedit\shared\configuration\Application;
use theedit\shared\configuration\ComponentFactory;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\shared\domain\User;
use theedit\shared\presentation\Request;
use theedit\tests\Support\InMemorySession;
use theedit\tests\Support\Make;
use theedit\tests\Support\TestDatabase;

if (PHP_SAPI !== 'cli') {
    exit;
}
require dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

const ARTICLES = 1000;
const REQUESTS = 20;
const LIMIT_MS = 2000;

$configuration = TestDatabase::configuration();
$setup = new ComponentFactory($configuration, new InMemorySession());
$database = $setup->database();
TestDatabase::empty($database->connection());
foreach ([Make::BEAUTY => 'Beauty', Make::SKINCARE => 'Skincare', Make::FASHION => 'Fashion'] as $id => $name) {
    $database->insert(
        'INSERT INTO categories (category_id, name, slug) VALUES (:id, :name, :slug)',
        ['id' => $id, 'name' => $name, 'slug' => strtolower($name)],
    );
}
$editor = new Editor(null, 'Edit', 'Or', 'editor@example.test', '-', 'Editor');
$reader = new Reader(null, 'Rea', 'Der', 'reader@example.test', '-', 'Reader');
$setup->userRepository()->save($editor);
$setup->userRepository()->save($reader);

$words = ['velvet', 'glow', 'morning', 'silk', 'ritual', 'calm', 'rose', 'linen', 'serum', 'blazer',
    'evening', 'texture', 'soft', 'light', 'bloom', 'cream', 'satin', 'wander', 'pearl', 'quiet'];
$skinTypes = SkinType::cases();
$budgets = BudgetRange::cases();
$database->transactional(function () use ($database, $editor, $words, $skinTypes, $budgets): void {
    for ($number = 0; $number < ARTICLES; $number++) {
        $text = '';
        for ($word = 0; $word < 400; $word++) {
            $text .= $words[($number * 7 + $word * $word) % 20] . ($word % 12 === 11 ? ". \n\n" : ' ');
        }
        $date = date('Y-m-d H:i:s', strtotime('2026-01-01') + $number * 7200);
        $database->insert(
            "INSERT INTO articles (editor_id, category_id, title, slug, excerpt, content, status, source,
                target_skin_type, budget_range, publication_date, created_at, updated_at)
             VALUES (:editor, :category, :title, :slug, :excerpt, :content, 'published', 'THE EDIT Editorial Team',
                :skin, :budget, :published, :created, :updated)",
            [
                'editor' => (int) $editor->getUserId(),
                'category' => $number % 3 + 1,
                'title' => ucfirst($words[$number % 20]) . ' story ' . $number,
                'slug' => 'story-' . $number,
                'excerpt' => 'A generated introduction about ' . $words[$number % 20] . '.',
                'content' => $text,
                'skin' => $number % 3 === 1 ? $skinTypes[$number % count($skinTypes)]->value : null,
                'budget' => $budgets[$number % count($budgets)]->value,
                'published' => $date, 'created' => $date, 'updated' => $date,
            ],
        );
    }
});

/** A new factory per request, as in a real PHP request. */
$visit = static function (?User $user = null) use ($configuration): ComponentFactory {
    $visitor = new ComponentFactory($configuration, new InMemorySession());
    if ($user !== null) {
        $visitor->authenticationService()->startSession($user);
    }

    return $visitor;
};
$readerId = (int) $reader->getUserId();
$visit($reader)->preferenceManagementService()->updatePreferences(
    $readerId,
    Make::preferences($readerId, [Make::SKINCARE], SkinType::Dry, BudgetRange::Mid),
);
$page = static function (Request $request, ?User $user = null) use ($configuration, $visit): void {
    $response = (new Application($configuration, $visit($user)))->handle($request);
    if ($response->status !== 200) {
        throw new RuntimeException($request->path . ' answered with status ' . $response->status);
    }
};

$scenarios = [
    'Keyword search, HTML page' => static fn (int $i) => $page(new Request('GET', '/search', ['q' => $words[$i % 20]])),
    'Search suggestions, JSON' => static fn (int $i) => $page(new Request('GET', '/api/search', ['q' => $words[$i % 20]], wantsJson: true)),
    'Category filter, HTML page' => static fn (int $i) => $page(new Request('GET', '/category/' . ['beauty', 'skincare', 'fashion'][$i % 3])),
    'Generate, rank and store recommendations' => static fn (int $i) => $visit($reader)->recommendationEngine()->generateRecommendations($readerId),
    'For You with stored results, HTML page' => static fn (int $i) => $page(new Request('GET', '/for-you'), $reader),
];

printf("PHP %s, database %s, %s\n", PHP_VERSION, $database->fetchOne('SELECT VERSION() AS v')['v'], php_uname('s') . ' ' . php_uname('m'));
printf("%d published articles, %d requests per scenario, limit %d ms\n\n", ARTICLES, REQUESTS, LIMIT_MS);
printf("%-42s %9s %9s %9s\n", 'Scenario', 'median', 'average', 'slowest');
$isWithinLimit = true;
foreach ($scenarios as $name => $request) {
    $times = [];
    for ($i = 0; $i < REQUESTS; $i++) {
        $start = hrtime(true);
        $request($i);
        $times[] = (hrtime(true) - $start) / 1e6;
    }
    sort($times);
    $median = ($times[intdiv(REQUESTS, 2) - 1] + $times[intdiv(REQUESTS, 2)]) / 2;
    printf("%-42s %6.1f ms %6.1f ms %6.1f ms\n", $name, $median, array_sum($times) / REQUESTS, end($times));
    $isWithinLimit = $isWithinLimit && end($times) < LIMIT_MS;
}
TestDatabase::empty($database->connection());
echo "\n", $isWithinLimit ? 'Every request stayed under the limit.' : 'At least one request was slower than the limit.', "\n";
exit($isWithinLimit ? 0 : 1);
