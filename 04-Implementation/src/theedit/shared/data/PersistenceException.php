<?php

declare(strict_types=1);

namespace theedit\shared\data;

use RuntimeException;

/** Storage failed. The technical cause is kept as "previous" and only logged. */
class PersistenceException extends RuntimeException
{
}
