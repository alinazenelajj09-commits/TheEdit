<?php

declare(strict_types=1);

namespace theedit\content\business;

use theedit\content\data\CoverImageStorage;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\ValidationException;

/** Decides whether an uploaded file is an acceptable cover image. */
class CoverImageService
{
    private const MAXIMUM_BYTES = 5 * 1024 * 1024;
    private const MAXIMUM_PIXELS = 40_000_000;
    private const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct(
        private readonly CoverImageStorage $storage,
        private readonly AuthorizationService $authorizationService,
    ) {
    }

    /** @return string the reference to keep in the article */
    public function accept(string $temporaryFile): string
    {
        $this->authorizationService->requireEditor();
        if (!is_file($temporaryFile) || filesize($temporaryFile) > self::MAXIMUM_BYTES) {
            throw new ValidationException(['cover_image' => 'The image must be smaller than 5 MB.']);
        }

        // The type is read from the contents; the file name and browser header are ignored.
        $mimeType = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryFile);
        $size = @getimagesize($temporaryFile);
        if (!in_array($mimeType, self::ALLOWED_TYPES, true) || $size === false || $size['mime'] !== $mimeType) {
            throw new ValidationException(['cover_image' => 'Upload a JPG, PNG or WebP image.']);
        }
        if ($size[0] < 400 || $size[1] < 300 || $size[0] * $size[1] > self::MAXIMUM_PIXELS) {
            throw new ValidationException(['cover_image' => 'The image must be at least 400 x 300 pixels and not larger than 40 megapixels.']);
        }

        return $this->storage->store($temporaryFile, $mimeType);
    }

    /** @return array{path: string, mimeType: string}|null */
    public function find(string $name): ?array
    {
        return $this->storage->find($name);
    }
}
