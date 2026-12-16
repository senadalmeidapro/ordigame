<?php

namespace App\Livewire\UI;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class MultiStepForm extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $steps = [];

    public int $currentStep = 0;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showProgress = true;

    public bool $linear = true;

    public ?string $submitLabel = 'Valider';

    public ?string $nextLabel = 'Suivant';

    public ?string $previousLabel = 'Pr?c?dent';

    public bool $completed = false;

    /**
     * @param  array<int, array<string, mixed>>  $steps
     * @param  array<string, mixed>  $form
     */
    public function mount(
        array $steps = [],
        array $form = [],
        int $currentStep = 0,
        bool $showProgress = true,
        bool $linear = true,
        ?string $submitLabel = 'Valider',
        ?string $nextLabel = 'Suivant',
        ?string $previousLabel = 'Pr?c?dent',
    ): void {
        $this->steps = array_values($steps);
        $this->form = $form;
        $this->currentStep = max(0, min($currentStep, max(count($this->steps) - 1, 0)));
        $this->showProgress = $showProgress;
        $this->linear = $linear;
        $this->submitLabel = $submitLabel;
        $this->nextLabel = $nextLabel;
        $this->previousLabel = $previousLabel;
    }

    public function goToStep(int $index): void
    {
        if ($index < 0 || $index >= count($this->steps)) {
            return;
        }

        if ($this->linear && $index > $this->currentStep) {
            return;
        }

        $this->currentStep = $index;
    }

    public function previous(): void
    {
        $this->goToStep($this->currentStep - 1);
    }

    public function next(): void
    {
        $this->validateCurrentStep();

        if ($this->currentStep < count($this->steps) - 1) {
            $this->currentStep++;
        }
    }

    public function submit(): void
    {
        $this->validateCurrentStep();
        $this->validateAllSteps();

        $this->completed = true;
        $this->dispatch('multi-step-form-submitted', form: $this->form);
    }

    protected function validateCurrentStep(): void
    {
        $step = $this->steps[$this->currentStep] ?? null;
        if (! is_array($step)) {
            return;
        }

        $rules = $step['rules'] ?? [];
        if (! is_array($rules) || $rules === []) {
            return;
        }

        $normalizedRules = [];
        foreach ($rules as $key => $rule) {
            if (is_string($key) || is_int($key)) {
                $normalizedRules[(string) $key] = $rule;
            }
        }

        if ($normalizedRules !== []) {
            $this->validate($this->prefixRules($normalizedRules));
        }
    }

    protected function validateAllSteps(): void
    {
        $allRules = [];
        foreach ($this->steps as $step) {
            if (! is_array($step)) {
                continue;
            }
            $rules = $step['rules'] ?? [];
            if (! is_array($rules) || $rules === []) {
                continue;
            }

            $normalizedRules = [];
            foreach ($rules as $key => $rule) {
                if (is_string($key) || is_int($key)) {
                    $normalizedRules[(string) $key] = $rule;
                }
            }

            foreach ($this->prefixRules($normalizedRules) as $key => $rule) {
                $allRules[$key] = $rule;
            }
        }

        if ($allRules !== []) {
            $this->validate($allRules);
        }
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    protected function prefixRules(array $rules): array
    {
        $prefixed = [];
        foreach ($rules as $key => $rule) {
            $prefixed[str_starts_with((string) $key, 'form.') ? $key : 'form.'.$key] = $rule;
        }

        return $prefixed;
    }

    public function stepIsActive(int $index): bool
    {
        return $this->currentStep === $index;
    }

    public function stepIsCompleted(int $index): bool
    {
        return $index < $this->currentStep;
    }

    public function progressPercent(): int
    {
        $count = count($this->steps);
        if ($count <= 1) {
            return 100;
        }

        return (int) round(($this->currentStep / ($count - 1)) * 100);
    }

    public function render(): View
    {
        return view('livewire.ui.multi-step-form');
    }
}
