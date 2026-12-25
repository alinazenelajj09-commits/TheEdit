<?php

declare(strict_types=1);

namespace theedit\shared\data;

/** A unique key or foreign key rejected the change. */
final class ConstraintViolationException extends PersistenceException
{
}
