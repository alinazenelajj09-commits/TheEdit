<?php

declare(strict_types=1);

namespace theedit\content\domain;

use DomainException;

final class InvalidStatusTransition extends DomainException
{
    public static function between(ArticleStatus $from, ArticleStatus $to): self
    {
        return new self(sprintf(
            'An article that is "%s" cannot become "%s".',
            $from->label(),
            $to->label(),
        ));
    }
}
