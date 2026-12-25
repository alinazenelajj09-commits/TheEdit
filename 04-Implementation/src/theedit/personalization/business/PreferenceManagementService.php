<?php

declare(strict_types=1);

namespace theedit\personalization\business;

use theedit\personalization\data\PreferenceRepository;
use theedit\personalization\domain\Preference;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\ValidationException;

/** Reads, checks and stores what a reader is interested in. */
class PreferenceManagementService
{
    public function __construct(
        private readonly PreferenceRepository $preferenceRepository,
        private readonly AuthorizationService $authorizationService,
    ) {
    }

    /** @return list<Preference> */
    public function getPreferences(int $readerId): array
    {
        $this->authorizationService->requireReader($readerId);

        return $this->preferenceRepository->getPreferences($readerId);
    }

    /** @param list<Preference> $preferences the complete new set */
    public function updatePreferences(int $readerId, array $preferences): void
    {
        $this->authorizationService->requireReader($readerId);
        if (!$this->validatePreferences($readerId, $preferences)) {
            throw new ValidationException(['interests' => 'Choose at least one interest, a skin type or a budget.']);
        }

        $this->preferenceRepository->savePreferences($readerId, $preferences);
    }

    /** @param list<Preference> $preferences */
    private function validatePreferences(int $readerId, array $preferences): bool
    {
        $interests = [];
        foreach ($preferences as $preference) {
            $interest = $preference->getInterest()?->getCategoryId() ?? 0;
            if ($preference->getReaderId() !== $readerId || $preference->isEmpty() || isset($interests[$interest])) {
                return false;
            }
            $interests[$interest] = true;
        }

        return $preferences !== [];
    }
}
