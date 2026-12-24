<?php

declare(strict_types=1);

namespace theedit\content\business;

/** The outcome of one content rule. */
final readonly class ValidationCheck
{
    public function __construct(
        public string $field,
        public string $rule,
        public bool $passed,
        public string $message,
    ) {
    }
}
