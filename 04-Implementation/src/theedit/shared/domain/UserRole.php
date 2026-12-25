<?php

declare(strict_types=1);

namespace theedit\shared\domain;

enum UserRole: string
{
    case Reader = 'reader';
    case Editor = 'editor';
}
