<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

/**
 * Turns the plain text of an article into HTML. Everything is escaped first;
 * only the few marks below produce tags, so submitted HTML is never executed.
 *
 *   ## Subheading    > Quotation    - List item    **bold**    *italic*
 *   ![Description](beauty/brushes)   a picture from the image library
 */
final readonly class ArticleContentRenderer
{
    public function __construct(private ImageRenderer $images)
    {
    }

    public function render(string $content): string
    {
        $html = '';
        $blocks = preg_split('/\n\s*\n/', str_replace("\r\n", "\n", trim($content))) ?: [];
        foreach ($blocks as $block) {
            $html .= $this->renderBlock(trim($block)) . "\n";
        }

        return $html;
    }

    private function renderBlock(string $block): string
    {
        if (preg_match('/^!\[([^\]]*)\]\(([a-z]+\/[a-z0-9-]+)\)$/', $block, $match) === 1) {
            $picture = $this->images->render($match[2], $match[1], '(max-width: 900px) 100vw, 900px');

            return $picture === '' ? '' : '<figure class="story-figure">' . $picture
                . '<figcaption>' . $this->escape($match[1]) . '</figcaption></figure>';
        }
        if (str_starts_with($block, '## ')) {
            return '<h2>' . $this->inline(substr($block, 3)) . '</h2>';
        }
        if (str_starts_with($block, '> ')) {
            $quote = (string) preg_replace('/^>\s?/m', '', $block);

            return '<blockquote><p>' . $this->inline($quote) . '</p></blockquote>';
        }
        if (preg_match('/^(- .+(\n|$))+$/', $block) === 1) {
            $items = array_map(
                fn (string $line): string => '<li>' . $this->inline(substr($line, 2)) . '</li>',
                explode("\n", $block),
            );

            return '<ul>' . implode('', $items) . '</ul>';
        }

        return '<p>' . nl2br($this->inline($block), false) . '</p>';
    }

    private function inline(string $text): string
    {
        $html = $this->escape($text);
        $html = (string) preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);

        return (string) preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $html);
    }

    private function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
