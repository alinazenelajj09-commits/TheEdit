<?php

declare(strict_types=1);

namespace theedit\shared\business;

/** The request is well formed, but the current state does not allow it. */
final class OperationRejectedException extends ApplicationException
{
}
