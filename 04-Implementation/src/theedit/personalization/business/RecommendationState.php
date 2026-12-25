<?php

declare(strict_types=1);

namespace theedit\personalization\business;

/** The processing states of one recommendation request (SAD 2.10, DDD 3.5). */
enum RecommendationState: string
{
    case Idle = 'Idle';
    case LoadingPreferences = 'Loading Preferences';
    case LoadingContent = 'Loading Content';
    case Processing = 'Processing';
    case SavingRecommendations = 'Saving Recommendations';
    case Completed = 'Completed';
    case Failed = 'Failed';
}
