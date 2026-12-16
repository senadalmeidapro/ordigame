<?php

namespace App\Livewire\UI;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Livewire\Attributes\Modelable;
use Livewire\Component;
use Livewire\WithFileUploads;

class FileUpload extends Component
{
    use WithFileUploads;

    #[Modelable]
    public mixed $value = null;

    /** @var mixed */
    public $uploads = null;

    public string $label = 'Fichier';

    public ?string $hint = null;

    public bool $multiple = false;

    public string $accept = '';

    public int $maxSize = 10240; // KB

    public string $disk = 'public';

    public string $directory = 'uploads';

    public bool $required = false;

    public bool $disabled = false;

    public ?string $error = null;

    public string $name = 'uploads';

    /** @var array<int, string> */
    public array $existing = [];

    /**
     * @param  array<int, string>  $existing
     */
    public function mount(
        string $label = 'Fichier',
        ?string $hint = null,
        bool $multiple = false,
        string $accept = '',
        int $maxSize = 10240,
        string $disk = 'public',
        string $directory = 'uploads',
        bool $required = false,
        bool $disabled = false,
        ?string $error = null,
        string $name = 'uploads',
        array $existing = [],
    ): void {
        $this->label = $label;
        $this->hint = $hint;
        $this->multiple = $multiple;
        $this->accept = $accept;
        $this->maxSize = $maxSize;
        $this->disk = $disk;
        $this->directory = $directory;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->error = $error;
        $this->name = $name;
        $this->existing = $existing;
    }

    public function updatedUploads(): void
    {
        $this->validateUploads();
        $this->value = $this->uploads;
    }

    public function removeUpload(int $index): void
    {
        if (! $this->multiple) {
            $this->uploads = null;
            $this->value = null;
            $this->resetValidation('uploads');

            return;
        }

        $files = Arr::wrap($this->uploads);
        unset($files[$index]);
        $files = array_values($files);
        $this->uploads = $files;
        $this->value = $files;
        $this->resetValidation('uploads.'.$index);
    }

    public function clearUploads(): void
    {
        $this->uploads = $this->multiple ? [] : null;
        $this->value = $this->uploads;
        $this->resetValidation();
    }

    protected function validateUploads(): void
    {
        $rules = [];
        $field = 'uploads';

        if ($this->multiple) {
            $rules[$field] = [$this->required ? 'required' : 'nullable', 'array'];
            $rules[$field.'.*'] = ['file', 'max:'.$this->maxSize];
            if ($this->accept !== '') {
                $rules[$field.'.*'][] = 'mimes:'.$this->normalizeMimes($this->accept);
            }
        } else {
            $rules[$field] = [$this->required ? 'required' : 'nullable', 'file', 'max:'.$this->maxSize];
            if ($this->accept !== '') {
                $rules[$field][] = 'mimes:'.$this->normalizeMimes($this->accept);
            }
        }

        $this->validate($rules);
    }

    /**
     * @return array<int, string>|string|null
     */
    public function storeUploads(): array|string|null
    {
        $this->validateUploads();

        if ($this->multiple) {
            $paths = [];
            foreach (Arr::wrap($this->uploads) as $file) {
                if ($file) {
                    $paths[] = $file->store($this->directory, $this->disk);
                }
            }

            return $paths;
        }

        if (! $this->uploads) {
            return null;
        }

        return $this->uploads->store($this->directory, $this->disk);
    }

    protected function normalizeMimes(string $accept): string
    {
        $parts = collect(explode(',', $accept))
            ->map(fn ($part) => trim($part))
            ->filter()
            ->map(function (string $part) {
                $part = ltrim($part, '.');
                if (str_contains($part, '/')) {
                    return match ($part) {
                        'image/jpeg' => 'jpg,jpeg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp',
                        'application/pdf' => 'pdf',
                        'text/plain' => 'txt',
                        default => str_replace('/', '', $part),
                    };
                }

                return $part;
            })
            ->flatMap(fn ($part) => explode(',', $part))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->unique()
            ->values();

        return $parts->implode(',');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPreviewItemsProperty(): array
    {
        $files = $this->multiple ? Arr::wrap($this->uploads) : ($this->uploads ? [$this->uploads] : []);

        return collect($files)->filter()->values()->map(function ($file, int $index) {
            $isImage = str_starts_with((string) $file->getMimeType(), 'image/');

            return [
                'index' => $index,
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'is_image' => $isImage,
                'temporary_url' => $isImage ? $file->temporaryUrl() : null,
            ];
        })->all();
    }

    public function render(): View
    {
        return view('livewire.ui.file-upload');
    }
}
