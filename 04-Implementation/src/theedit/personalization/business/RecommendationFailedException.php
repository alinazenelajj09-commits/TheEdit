<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\shared\business\ApplicationException;

/** Loading, scoring or saving failed; no result is presented as complete. */
final class RecommendationFailedException extends ApplicationException
{
}
