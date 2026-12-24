<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Content;

use PHPUnit\Framework\TestCase;
use theedit\shared\presentation\ArticleContentRenderer;
use theedit\shared\presentation\ImageRenderer;

final class ArticleContentRendererTest extends TestCase
{
    private ArticleContentRenderer $renderer;

    protected function setUp(): void
    {
        $this->renderer = new ArticleContentRenderer(new ImageRenderer(dirname(__DIR__, 3) . '/public/assets/images', ''));
    }

    public function testHtmlWrittenByAnEditorIsShownAsText(): void
    {
        $html = $this->renderer->render('<script>alert(1)</script> and <img src=x onerror=alert(1)>');

        self::assertStringNotContainsString('<script', $html);
        self::assertStringNotContainsString('<img', $html);
        self::assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testTheSmallMarkupBecomesSemanticHtml(): void
    {
        $html = $this->renderer->render("## Title\n\n> A quote\n\n- one\n- two\n\nA **bold** word");

        self::assertStringContainsString('<h2>Title</h2>', $html);
        self::assertStringContainsString('<blockquote><p>A quote</p></blockquote>', $html);
        self::assertStringContainsString('<ul><li>one</li><li>two</li></ul>', $html);
        self::assertStringContainsString('<strong>bold</strong>', $html);
    }
}
