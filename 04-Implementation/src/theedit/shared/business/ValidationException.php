<?php

declare(strict_types=1);

namespace theedit\shared\business;

/** The submitted information broke one or more rules; errors are keyed by field. */
final class ValidationException extends ApplicationException
{
    /** @param array<string, string> $errors */
    public function __construct(private readonly array $errors)
    {
        parent::__construct(implode(' ', $errors));
    }

    /** @return array<string, string> */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
