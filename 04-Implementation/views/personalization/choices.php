<?php
/** The three questions, shared by the onboarding quiz and the preferences page. */
/** @var list<\theedit\content\domain\Category> $categories @var list<int|null> $chosenInterests */
$radio = function (string $name, string $value, string $title, string $detail, bool $checked): string {
    return sprintf(
        '<label class="option"><input type="radio" name="%s" value="%s"%s><span><strong>%s</strong>%s</span></label>',
        $name,
        $value,
        $checked ? ' checked' : '',
        $this->e($title),
        $detail !== '' ? '<small>' . $this->e($detail) . '</small>' : '',
    );
};
?>
<fieldset class="step" data-step>
    <legend>What would you love to see more of?</legend>
    <p class="step-hint">Choose as many as you like.</p>
    <div class="interest-grid">
        <?php foreach ($categories as $category): ?>
        <label class="interest">
            <input type="checkbox" name="interests[]" value="<?= $category->getCategoryId() ?>"<?= in_array($category->getCategoryId(), $chosenInterests, true) ? ' checked' : '' ?>>
            <span class="interest-image"><?= $this->picture($category->getCoverImage(), '', '(max-width: 640px) 45vw, 20vw', true) ?></span>
            <span class="interest-name"><?= $this->e($category->getName()) ?><?= $this->icon('check') ?></span>
        </label>
        <?php endforeach ?>
    </div>
</fieldset>
<fieldset class="step" data-step>
    <legend>Let’s get to know your skin.</legend>
    <p class="step-hint">We use this for skincare stories only.</p>
    <div class="option-grid">
        <?php foreach (\theedit\shared\domain\SkinType::forReaders() as $option): ?>
        <?= $radio('skin_type', $option->value, $option->label(), '', $skinType === $option) ?>
        <?php endforeach ?>
        <?= $radio('skin_type', 'not_sure', 'Not sure', '', false) ?>
        <?= $radio('skin_type', '', 'Prefer not to specify', '', $skinType === null) ?>
    </div>
</fieldset>
<fieldset class="step" data-step>
    <legend>What’s your preferred budget?</legend>
    <p class="step-hint">For a single piece or product.</p>
    <div class="option-grid">
        <?php foreach (\theedit\shared\domain\BudgetRange::cases() as $option): ?>
        <?= $radio('budget_range', $option->value, $option->label(), $option->range(), $budget === $option) ?>
        <?php endforeach ?>
        <?= $radio('budget_range', '', 'No preference', '', $budget === null) ?>
    </div>
</fieldset>
