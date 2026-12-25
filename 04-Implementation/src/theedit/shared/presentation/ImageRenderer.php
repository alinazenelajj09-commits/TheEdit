<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

/**
 * Writes responsive picture elements. An image reference is either a library
 * name such as "beauty/blush" or "upload:<file>" for an uploaded cover.
 */
final readonly class ImageRenderer
{
    private const UPLOAD_PREFIX = 'upload:';

    public function __construct(private string $imageDirectory, private string $baseUrl)
    {
    }

    public function render(
        ?string $reference,
        string $alt,
        string $sizes = '100vw',
        bool $eager = false,
    ): string {
        $attributes = sprintf(
            'alt="%s" %s decoding="async"',
            htmlspecialchars($alt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            $eager ? 'fetchpriority="high"' : 'loading="lazy"',
        );

        if ($reference !== null && str_starts_with($reference, self::UPLOAD_PREFIX)) {
            $file = rawurlencode(substr($reference, strlen(self::UPLOAD_PREFIX)));

            return sprintf('<picture><img src="%s/media/%s" %s></picture>', $this->baseUrl, $file, $attributes);
        }

        if ($reference === null || !$this->isInLibrary($reference)) {
            $reference = 'editorial/latte';
        }
        $url = $this->baseUrl . '/assets/images/' . $reference;
        $sources = [];
        foreach ([480, 1000, 1600] as $width) {
            if (is_file($this->imageDirectory . '/' . $reference . '-' . $width . '.webp')) {
                $sources[] = sprintf('%s-%d.webp %dw', $url, $width, $width);
            }
        }
        [$width, $height] = getimagesize($this->imageDirectory . '/' . $reference . '-800.jpg') ?: [800, 1000];

        return sprintf(
            '<picture><source type="image/webp" srcset="%s" sizes="%s"><img src="%s-800.jpg" width="%d" height="%d" %s></picture>',
            implode(', ', $sources),
            htmlspecialchars($sizes, ENT_QUOTES, 'UTF-8'),
            $url,
            $width,
            $height,
            $attributes,
        );
    }

    /** @return list<string> library names of the five category folders and the hero folder */
    public function library(): array
    {
        $names = [];
        foreach (glob($this->imageDirectory . '/*/*-800.jpg') ?: [] as $file) {
            $folder = basename(dirname($file));
            if ($folder !== 'editorial') {
                $names[] = $folder . '/' . basename($file, '-800.jpg');
            }
        }
        sort($names);

        return $names;
    }

    public function isInLibrary(string $reference): bool
    {
        return preg_match('#^[a-z]+/[a-z0-9-]+$#', $reference) === 1
            && is_file($this->imageDirectory . '/' . $reference . '-800.jpg');
    }
}
