<?php

namespace App\Livewire\UI;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class SearchableSelect extends Component
{
    #[Modelable]
    public mixed $value = null;

    public string $label = '';

    public ?string $placeholder = 'S?lectionner...';

    public ?string $searchPlaceholder = 'Rechercher...';

    public bool $multiple = false;

    public bool $disabled = false;

    public bool $required = false;

    public ?string $hint = null;

    public ?string $name = null;

    /** @var array<int, array<string, mixed>> */
    public array $options = [];

    public ?string $optionsModel = null;

    public string $optionValue = 'id';

    public string $optionLabel = 'name';

    public ?string $searchField = null;

    public int $limit = 20;

    public string $query = '';

    public bool $open = false;

    /**
     * @param  array<int, mixed>  $options
     */
    public function mount(
        string $label = '',
        ?string $placeholder = 'S?lectionner...',
        ?string $searchPlaceholder = 'Rechercher...',
        bool $multiple = false,
        bool $disabled = false,
        bool $required = false,
        ?string $hint = null,
        ?string $name = null,
        array $options = [],
        ?string $optionsModel = null,
        string $optionValue = 'id',
        string $optionLabel = 'name',
        ?string $searchField = null,
        int $limit = 20,
    ): void {
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->searchPlaceholder = $searchPlaceholder;
        $this->multiple = $multiple;
        $this->disabled = $disabled;
        $this->required = $required;
        $this->hint = $hint;
        $this->name = $name;
        $this->options = $options;
        $this->optionsModel = $optionsModel;
        $this->optionValue = $optionValue;
        $this->optionLabel = $optionLabel;
        $this->searchField = $searchField ?? $optionLabel;
        $this->limit = $limit;

        if ($this->multiple && ! is_array($this->value)) {
            $this->value = $this->value ? [$this->value] : [];
        }
    }

    public function toggle(): void
    {
        if ($this->disabled) {
            return;
        }

        $this->open = ! $this->open;
        if (! $this->open) {
            $this->query = '';
        }
    }

    public function close(): void
    {
        $this->open = false;
        $this->query = '';
    }

    public function selectOption(string|int $optionValue): void
    {
        if ($this->disabled) {
            return;
        }

        if ($this->multiple) {
            $current = is_array($this->value) ? $this->value : [];
            if (in_array($optionValue, $current, true)) {
                $current = array_values(array_filter($current, fn ($v) => $v !== $optionValue));
            } else {
                $current[] = $optionValue;
            }
            $this->value = array_values($current);
        } else {
            $this->value = $optionValue;
            $this->close();
        }
    }

    public function clear(): void
    {
        $this->value = $this->multiple ? [] : null;
        $this->query = '';
    }

    public function removeValue(string|int $optionValue): void
    {
        if (! $this->multiple || ! is_array($this->value)) {
            return;
        }

        $this->value = array_values(array_filter($this->value, fn ($v) => $v !== $optionValue));
    }

    /**
     * @return array<int, array{value: string|int, label: string}>
     */
    public function getFilteredOptionsProperty(): array
    {
        $options = $this->resolveOptions();

        if (trim($this->query) !== '') {
            $q = mb_strtolower($this->query);
            $options = array_values(array_filter($options, fn ($opt) => str_contains(mb_strtolower((string) $opt['label']), $q)));
        }

        return array_slice($options, 0, $this->limit);
    }

    /**
     * @return array<int, array{value: string|int, label: string}>
     */
    public function resolveOptions(): array
    {
        if ($this->optionsModel && class_exists($this->optionsModel)) {
            $query = $this->optionsModel::query();
            if (trim($this->query) !== '') {
                $query->where($this->searchField, 'like', '%'.$this->query.'%');
            }

            return $query->limit($this->limit)->get()->map(function ($model): array {
                $value = data_get($model, $this->optionValue);
                $label = data_get($model, $this->optionLabel);

                return [
                    'value' => is_int($value) || is_string($value) ? $value : (is_scalar($value) ? (string) $value : ''),
                    'label' => is_scalar($label) ? (string) $label : '',
                ];
            })->all();
        }

        return collect($this->options)->map(function (mixed $option): array {
            if (is_array($option)) {
                $value = $option['value'] ?? $option[$this->optionValue] ?? null;
                $label = $option['label'] ?? $option[$this->optionLabel] ?? $value;

                return [
                    'value' => is_int($value) || is_string($value) ? $value : (is_scalar($value) ? (string) $value : ''),
                    'label' => is_scalar($label) ? (string) $label : '',
                ];
            }

            $scalar = is_int($option) || is_string($option) ? $option : (is_scalar($option) ? (string) $option : '');

            return ['value' => $scalar, 'label' => (string) $scalar];
        })->filter(fn (array $opt): bool => $opt['value'] !== '')->values()->all();
    }

    /**
     * @return array<int, array{value: string|int, label: string}>
     */
    public function getSelectedOptionsProperty(): array
    {
        $values = $this->multiple ? array_values((array) $this->value) : ($this->value !== null && $this->value !== '' ? [$this->value] : []);
        if ($values === []) {
            return [];
        }

        $options = $this->resolveOptionsForValues($values);
        $labels = [];
        foreach ($values as $v) {
            $found = collect($options)->first(fn ($o) => (string) $o['value'] === (string) $v);
            $labels[] = $found ?? ['value' => $v, 'label' => (string) $v];
        }

        return $labels;
    }

    /**
     * @param  array<int, string|int>  $values
     * @return array<int, array{value: string|int, label: string}>
     */
    /**
     * @param  array<int, string|int>  $values
     * @return array<int, array{value: string|int, label: string}>
     */
    protected function resolveOptionsForValues(array $values): array
    {
        if ($this->optionsModel && class_exists($this->optionsModel)) {
            $query = $this->optionsModel::query()->whereIn($this->optionValue, $values);

            /** @var array<int, array{value: string|int, label: string}> $mapped */
            $mapped = $query->get()->map(function ($model): array {
                $value = data_get($model, $this->optionValue);
                $label = data_get($model, $this->optionLabel);

                return [
                    'value' => is_int($value) || is_string($value) ? $value : (is_scalar($value) ? (string) $value : ''),
                    'label' => is_scalar($label) ? (string) $label : '',
                ];
            })->all();

            return $mapped;
        }

        /** @var array<int, array{value: string|int, label: string}> $mapped */
        $mapped = collect($this->options)->map(function (mixed $option): array {
            $value = is_array($option) ? ($option['value'] ?? $option[$this->optionValue] ?? null) : $option;
            $label = is_array($option) ? ($option['label'] ?? $option[$this->optionLabel] ?? $value) : $option;

            $normalizedValue = is_int($value) || is_string($value) ? $value : (is_scalar($value) ? (string) $value : '');
            $normalizedLabel = is_scalar($label) ? (string) $label : (is_scalar($normalizedValue) ? (string) $normalizedValue : '');

            return ['value' => $normalizedValue, 'label' => $normalizedLabel];
        })->filter(fn (array $opt): bool => in_array($opt['value'], $values, false))->values()->all();

        return $mapped;
    }

    public function isSelected(string|int $optionValue): bool
    {
        if ($this->multiple) {
            return in_array($optionValue, is_array($this->value) ? $this->value : [], true);
        }

        return (string) $this->value === (string) $optionValue;
    }

    public function render(): View
    {
        return view('livewire.ui.searchable-select');
    }
}
