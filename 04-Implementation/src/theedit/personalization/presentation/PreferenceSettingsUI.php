<?php

declare(strict_types=1);

namespace theedit\personalization\presentation;

use theedit\content\business\ContentDiscoveryService;
use theedit\personalization\business\PreferenceManagementService;
use theedit\personalization\domain\Preference;
use theedit\shared\business\AuthorizationService;
use theedit\shared\business\ValidationException;
use theedit\shared\domain\BudgetRange;
use theedit\shared\domain\SkinType;
use theedit\shared\presentation\Request;
use theedit\shared\presentation\Response;
use theedit\shared\presentation\View;

/** The onboarding quiz and the page where preferences are changed later. */
class PreferenceSettingsUI
{
    public function __construct(
        private readonly PreferenceManagementService $preferenceManagementService,
        private readonly ContentDiscoveryService $contentDiscoveryService,
        private readonly AuthorizationService $authorizationService,
        private readonly View $view,
    ) {
    }

    public function showOnboarding(Request $request): Response
    {
        return $this->form('onboarding', $this->storedPreferences(), []);
    }

    public function finishOnboarding(Request $request): Response
    {
        return $this->submitPreferences($request, 'onboarding', '/onboarding/ready');
    }

    public function showReady(Request $request): Response
    {
        return $this->view->page('personalization/ready', [
            'title' => 'Your personal edit is ready',
            'preferences' => $this->storedPreferences(),
        ]);
    }

    public function displayPreferences(Request $request): Response
    {
        return $this->form('preferences', $this->storedPreferences(), []);
    }

    public function savePreferences(Request $request): Response
    {
        return $this->submitPreferences($request, 'preferences', '/for-you');
    }

    private function submitPreferences(Request $request, string $template, string $next): Response
    {
        $readerId = (int) $this->authorizationService->requireReader()->getUserId();
        $preferences = $this->readPreferences($request, $readerId);
        try {
            $this->preferenceManagementService->updatePreferences($readerId, $preferences);
        } catch (ValidationException $exception) {
            return $this->form($template, $preferences, $exception->getErrors(), 422);
        }
        if ($template === 'preferences') {
            $this->view->flash('Your preferences are saved. This is your new edit.');
        }

        return Response::redirect($this->view->url($next));
    }

    /** @return list<Preference> one per interest; "not sure" and "no preference" stay unspecified */
    private function readPreferences(Request $request, int $readerId): array
    {
        $skinType = SkinType::tryFrom($request->text('skin_type'));
        $skinType = $skinType === SkinType::All ? null : $skinType;
        $budget = BudgetRange::tryFrom($request->text('budget_range'));

        $preferences = [];
        foreach ($this->contentDiscoveryService->getCategories() as $category) {
            if (in_array((string) $category->getCategoryId(), $request->texts('interests'), true)) {
                $preferences[] = new Preference(null, $readerId, $category, $skinType, $budget);
            }
        }

        return $preferences !== [] ? $preferences : [new Preference(null, $readerId, null, $skinType, $budget)];
    }

    /** @return list<Preference> */
    private function storedPreferences(): array
    {
        $reader = $this->authorizationService->requireReader();

        return $this->preferenceManagementService->getPreferences((int) $reader->getUserId());
    }

    /**
     * @param list<Preference> $preferences
     * @param array<string, string> $errors
     */
    private function form(string $template, array $preferences, array $errors, int $status = 200): Response
    {
        return $this->view->page('personalization/' . $template, [
            'title' => $template === 'onboarding' ? 'Make The Edit yours' : 'Your preferences',
            'categories' => $this->contentDiscoveryService->getCategories(),
            'chosenInterests' => array_map(
                static fn (Preference $preference): ?int => $preference->getInterest()?->getCategoryId(),
                $preferences,
            ),
            'skinType' => ($preferences[0] ?? null)?->getSkinType(),
            'budget' => ($preferences[0] ?? null)?->getBudgetRange(),
            'errors' => $errors,
        ], 'site', $status);
    }
}
