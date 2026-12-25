<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

use DateTimeInterface;
use theedit\content\domain\Category;
use theedit\shared\business\SessionStore;
use theedit\shared\domain\User;

/** Renders the PHP templates in views/. Inside a template, $this is this object. */
final class View
{
    private const FLASH_KEY = 'flash';

    /**
     * @param \Closure(): list<Category> $categories
     * @param \Closure(): ?User $currentUser
     * @param \Closure(): list<int> $savedArticleIds
     */
    public function __construct(
        private readonly string $templateDirectory,
        private readonly string $publicDirectory,
        private readonly string $baseUrl,
        private readonly string $path,
        private readonly CsrfGuard $csrf,
        private readonly SessionStore $session,
        private readonly ImageRenderer $images,
        private readonly \Closure $categories,
        private readonly \Closure $currentUser,
        private readonly \Closure $savedArticleIds,
    ) {
    }

    /** @param array<string, mixed> $data */
    public function page(string $template, array $data = [], string $layout = 'site', int $status = 200): Response
    {
        $content = $this->partial($template, $data);

        return new Response($this->partial('layouts/' . $layout, $data + ['content' => $content]), $status);
    }

    /** @param array<string, mixed> $data */
    public function partial(string $template, array $data = []): string
    {
        $render = function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            try {
                require $__file;

                return (string) ob_get_clean();
            } catch (\Throwable $exception) {
                ob_end_clean();
                throw $exception;
            }
        };

        return $render->call($this, $this->templateDirectory . '/' . $template . '.php', $data);
    }

    public function e(string|int|float|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function url(string $path): string
    {
        return $this->baseUrl . $path;
    }

    /** The modification time in the address makes browsers fetch a changed file. */
    public function asset(string $path): string
    {
        $file = $this->publicDirectory . '/assets/' . $path;

        return $this->baseUrl . '/assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : 0);
    }

    public function picture(?string $reference, string $alt, string $sizes = '100vw', bool $eager = false): string
    {
        return $this->images->render($reference, $alt, $sizes, $eager);
    }

    public function icon(string $name): string
    {
        $svg = (string) file_get_contents($this->publicDirectory . '/assets/icons/' . basename($name) . '.svg');
        $svg = (string) preg_replace('/<!--.*?-->\s*/s', '', $svg);

        return trim(str_replace('<svg', '<svg aria-hidden="true" focusable="false"', $svg));
    }

    public function csrfField(): string
    {
        return sprintf('<input type="hidden" name="%s" value="%s">', CsrfGuard::FIELD, $this->csrf->token());
    }

    public function csrfToken(): string
    {
        return $this->csrf->token();
    }

    public function date(?DateTimeInterface $date): string
    {
        return $date === null ? '' : $date->format('j F Y');
    }

    public function isCurrent(string $path): bool
    {
        return $this->path === $path;
    }

    public function currentPath(): string
    {
        return $this->path;
    }

    /** @return list<Category> */
    public function categories(): array
    {
        return ($this->categories)();
    }

    public function user(): ?User
    {
        return ($this->currentUser)();
    }

    public function isSaved(?int $articleId): bool
    {
        return in_array($articleId, ($this->savedArticleIds)(), true);
    }

    public function flash(string $message): void
    {
        $this->session->set(self::FLASH_KEY, $message);
    }

    public function takeFlash(): ?string
    {
        $message = $this->session->get(self::FLASH_KEY);
        if ($message !== null) {
            $this->session->remove(self::FLASH_KEY);
        }

        return $message;
    }
}
