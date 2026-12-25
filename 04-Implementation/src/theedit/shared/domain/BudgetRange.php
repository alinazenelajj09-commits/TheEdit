<?php

declare(strict_types=1);

namespace theedit\shared\domain;

/** Non-overlapping price ranges: [0,25) [25,60) [60,120] (120,...). */
enum BudgetRange: string
{
    case Budget = 'budget';
    case Mid = 'mid';
    case Premium = 'premium';
    case Luxury = 'luxury';

    public function label(): string
    {
        return match ($this) {
            self::Budget => 'Budget-friendly',
            self::Mid => 'Mid-range',
            self::Premium => 'Premium',
            self::Luxury => 'Luxury',
        };
    }

    public function range(): string
    {
        return match ($this) {
            self::Budget => 'Under €25',
            self::Mid => '€25 to under €60',
            self::Premium => '€60 to €120',
            self::Luxury => 'Over €120',
        };
    }
}
