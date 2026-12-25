<?php

declare(strict_types=1);

namespace theedit\shared\business;

use RuntimeException;

/** Base of the expected failures whose message can be shown to the user. */
abstract class ApplicationException extends RuntimeException
{
}
