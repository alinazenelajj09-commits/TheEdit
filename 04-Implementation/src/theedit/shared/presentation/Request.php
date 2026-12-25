<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

/** One HTTP request, independent of the PHP superglobals so that it can be tested. */
final readonly class Request
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $form
     * @param array<string, array<string, mixed>> $files
     */
    public function __construct(
        public string $method,
        public string $path,
        public array $query = [],
        public array $form = [],
        public array $files = [],
        public string $baseUrl = '',
        public bool $wantsJson = false,
        public bool $isLocal = false,
        public bool $bodyTooLarge = false,
    ) {
    }

    public static function fromGlobals(): self
    {
        $path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
        $base = self::detectBaseUrl($path);
        $path = '/' . trim(substr($path, strlen($base)), '/');
        if ($path === '/index.php') {
            $path = '/';
        }
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        return new self(
            $method === 'HEAD' ? 'GET' : $method,
            $path,
            $_GET,
            $_POST,
            $_FILES,
            $base,
            str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json'),
            in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true),
            // PHP empties $_POST when the body is larger than post_max_size.
            $method === 'POST' && $_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0,
        );
    }

    public function text(string $name): string
    {
        $value = $this->form[$name] ?? '';

        return is_string($value) ? $value : '';
    }

    public function number(string $name): ?int
    {
        $value = $this->text($name);

        return ctype_digit($value) && strlen($value) < 10 ? (int) $value : null;
    }

    /** @return list<string> */
    public function texts(string $name): array
    {
        $values = $this->form[$name] ?? [];

        return is_array($values) ? array_values(array_filter($values, 'is_string')) : [];
    }

    public function queryText(string $name): string
    {
        $value = $this->query[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    public function queryNumber(string $name): ?int
    {
        $value = $this->queryText($name);

        return ctype_digit($value) && strlen($value) < 10 ? (int) $value : null;
    }

    /**
     * "" at the root of a host, "/the-edit" in a subdirectory. The part
     * "/public" is left out when the request arrived through the outer .htaccess.
     */
    private static function detectBaseUrl(string $path): string
    {
        $directory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        foreach ([$directory, (string) preg_replace('#/public$#', '', $directory)] as $candidate) {
            if ($candidate === '' || $path === $candidate || str_starts_with($path, $candidate . '/')) {
                return $candidate;
            }
        }

        return '';
    }
}
