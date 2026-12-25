<?php

declare(strict_types=1);

namespace theedit\shared\domain;

enum SkinType: string
{
    /** Only for articles: the text is meant for every skin type. */
    case All = 'all';
    case Normal = 'normal';
    case Dry = 'dry';
    case Oily = 'oily';
    case Combination = 'combination';
    case Sensitive = 'sensitive';

    public function label(): string
    {
        return $this === self::All ? 'All skin types' : ucfirst($this->value);
    }

    /** @return list<self> the values a reader may choose */
    public static function forReaders(): array
    {
        return array_values(array_filter(self::cases(), static fn (self $type): bool => $type !== self::All));
    }

    public function suits(self $readerSkinType): bool
    {
        return $this === self::All || $this === $readerSkinType;
    }
}
