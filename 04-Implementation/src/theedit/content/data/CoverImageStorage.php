<?php

declare(strict_types=1);

namespace theedit\content\data;

use theedit\shared\data\PersistenceException;

/** Keeps uploaded covers outside the public directory, under generated names. */
class CoverImageStorage
{
    public const PREFIX = 'upload:';
    private const MAX_WIDTH = 1600;
    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct(private readonly string $directory)
    {
    }

    /** @return string the reference stored in articles.cover_image */
    public function store(string $temporaryFile, string $mimeType): string
    {
        $extension = self::EXTENSIONS[$mimeType] ?? throw new PersistenceException('Unsupported image type.');
        if (!is_dir($this->directory) && !mkdir($this->directory, 0775, true)) {
            throw new PersistenceException('The upload directory is not available.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        $target = $this->directory . DIRECTORY_SEPARATOR . $name;
        if (!$this->reencode($temporaryFile, $target, $mimeType) && !copy($temporaryFile, $target)) {
            throw new PersistenceException('The image could not be stored.');
        }

        return self::PREFIX . $name;
    }

    /** @return array{path: string, mimeType: string}|null */
    public function find(string $name): ?array
    {
        if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name, $match) !== 1) {
            return null;
        }
        $path = $this->directory . DIRECTORY_SEPARATOR . $name;

        return is_file($path)
            ? ['path' => $path, 'mimeType' => (string) array_search($match[1], self::EXTENSIONS, true)]
            : null;
    }

    /** Redrawing the picture drops metadata and anything hidden behind the pixels. */
    private function reencode(string $source, string $target, string $mimeType): bool
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }
        $image = @imagecreatefromstring((string) file_get_contents($source));
        if ($image === false) {
            return false;
        }
        if (imagesx($image) > self::MAX_WIDTH) {
            $image = imagescale($image, self::MAX_WIDTH) ?: $image;
        }
        if ($mimeType !== 'image/jpeg') {
            imagepalettetotruecolor($image);
            imagesavealpha($image, true);
        }

        return match ($mimeType) {
            'image/png' => imagepng($image, $target),
            'image/webp' => function_exists('imagewebp') && imagewebp($image, $target, 82),
            default => imagejpeg($image, $target, 85),
        };
    }
}
