<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\shared\business\ApplicationException;

/** Recommendations need preferences; the interface answers with the preference setup. */
final class PreferencesRequiredException extends ApplicationException
{
}
