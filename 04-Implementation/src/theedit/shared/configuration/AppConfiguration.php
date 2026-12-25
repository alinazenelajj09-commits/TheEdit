<?php

declare(strict_types=1);

namespace theedit\shared\configuration;

/** Settings from the .env file; real environment variables win over the file. */
final readonly class AppConfiguration
{
    /** @param array<string, string> $values */
    public function __construct(private array $values, public string $rootDirectory)
    {
    }

    public static function load(string $rootDirectory): self
    {
        $values = [];
        $file = $rootDirectory . '/.env';
        $lines = is_file($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : false;
        foreach ($lines ?: [] as $line) {
            if (preg_match('/^\s*([A-Z][A-Z0-9_]*)\s*=\s*(.*?)\s*$/', $line, $match) === 1) {
                $values[$match[1]] = trim($match[2], '"\'');
            }
        }

        return new self($values, $rootDirectory);
    }

    public function get(string $name, string $default = ''): string
    {
        $environment = getenv($name);

        return $environment !== false ? $environment : ($this->values[$name] ?? $default);
    }

    /** Anything other than "local" is treated as production. */
    public function isLocal(): bool
    {
        return $this->get('APP_ENV', 'local') === 'local';
    }
}
