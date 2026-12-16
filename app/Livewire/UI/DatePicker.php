<?php

namespace App\Livewire\UI;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class DatePicker extends Component
{
    #[Modelable]
    public ?string $value = null;

    public string $label = '';

    public ?string $hint = null;

    public ?string $placeholder = 'YYYY-MM-DD';

    public ?string $name = null;

    public ?string $minDate = null;

    public ?string $maxDate = null;

    public bool $required = false;

    public bool $disabled = false;

    public string $format = 'Y-m-d';

    public ?string $error = null;

    /** @var array<int, string> */
    public array $disabledDates = [];

    /**
     * @param  array<int, string>  $disabledDates
     */
    public function mount(
        string $label = '',
        ?string $hint = null,
        ?string $placeholder = 'YYYY-MM-DD',
        ?string $name = null,
        ?string $minDate = null,
        ?string $maxDate = null,
        bool $required = false,
        bool $disabled = false,
        string $format = 'Y-m-d',
        ?string $error = null,
        array $disabledDates = [],
    ): void {
        $this->label = $label;
        $this->hint = $hint;
        $this->placeholder = $placeholder;
        $this->name = $name;
        $this->minDate = $minDate;
        $this->maxDate = $maxDate;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->format = $format;
        $this->error = $error;
        $this->disabledDates = $disabledDates;
    }

    public function updatedValue(mixed $value): void
    {
        if ($value === '' || $value === null) {
            $this->value = null;

            return;
        }

        if (! is_string($value)) {
            $this->addError('value', 'Date invalide.');

            return;
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $value);
        } catch (\Throwable) {
            $date = null;
        }

        if (! $date || $date->format('Y-m-d') !== $value) {
            $this->addError('value', 'Le format de date est invalide.');

            return;
        }

        if ($this->minDate && $value < $this->minDate) {
            $this->addError('value', 'La date est ant?rieure au minimum autoris?.');
        }

        if ($this->maxDate && $value > $this->maxDate) {
            $this->addError('value', 'La date d?passe le maximum autoris?.');
        }

        if (in_array($value, $this->disabledDates, true)) {
            $this->addError('value', 'Cette date n\'est pas disponible.');
        }
    }

    public function render(): View
    {
        return view('livewire.ui.date-picker');
    }
}
