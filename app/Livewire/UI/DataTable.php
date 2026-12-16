<?php

namespace App\Livewire\UI;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
{
    use WithPagination;

    /** @var array<int, array<string, mixed>> */
    public array $columns = [];

    /** @var array<int, array<string, mixed>>|null */
    public ?array $rows = null;

    public ?string $model = null;

    /** @var array<int, string> */
    public array $searchable = [];

    /** @var array<string, string|null> */
    public array $filters = [];

    /** @var array<int, array<string, mixed>> */
    public array $filterDefinitions = [];

    #[Url(as: 'q')]
    public string $search = '';

    public ?string $sortField = null;

    public string $sortDirection = 'asc';

    public int $perPage = 10;

    /** @var array<int, int> */
    public array $perPageOptions = [10, 25, 50];

    public bool $selectable = false;

    public string $rowKey = 'id';

    public ?string $emptyTitle = 'Aucun r?sultat';

    public ?string $emptyDescription = 'Aucune donn?e ne correspond ? votre recherche.';

    public ?string $rowActionsView = null;

    public ?string $bulkActionsView = null;

    /** @var array<int, string|int> */
    public array $selected = [];

    public bool $selectPage = false;

    /**
     * @param  array<int, array<string, mixed>>  $columns
     * @param  array<int, array<string, mixed>>|null  $rows
     * @param  array<int, string>  $searchable
     * @param  array<string, string|null>  $filters
     * @param  array<int, array<string, mixed>>  $filterDefinitions
     */
    public function mount(
        array $columns = [],
        ?array $rows = null,
        ?string $model = null,
        array $searchable = [],
        array $filters = [],
        array $filterDefinitions = [],
        ?string $sortField = null,
        string $sortDirection = 'asc',
        int $perPage = 10,
        bool $selectable = false,
        string $rowKey = 'id',
        ?string $emptyTitle = null,
        ?string $emptyDescription = null,
        ?string $rowActionsView = null,
        ?string $bulkActionsView = null,
    ): void {
        $this->columns = $columns;
        $this->rows = $rows;
        $this->model = $model;
        $this->searchable = $searchable;
        $this->filters = $filters;
        $this->filterDefinitions = $filterDefinitions;
        $this->sortField = $sortField;
        $this->sortDirection = $sortDirection === 'desc' ? 'desc' : 'asc';
        $this->perPage = $perPage;
        $this->selectable = $selectable;
        $this->rowKey = $rowKey;
        $this->emptyTitle = $emptyTitle ?? $this->emptyTitle;
        $this->emptyDescription = $emptyDescription ?? $this->emptyDescription;
        $this->rowActionsView = $rowActionsView;
        $this->bulkActionsView = $bulkActionsView;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->clearSelection();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
        $this->clearSelection();
    }

    public function updatedFilters(): void
    {
        $this->resetPage();
        $this->clearSelection();
    }

    public function updatedSelectPage(bool $value): void
    {
        if (! $value) {
            $this->selected = [];

            return;
        }

        $this->selected = $this->currentPageKeys();
    }

    public function sortBy(string $field): void
    {
        $column = collect($this->columns)->firstWhere('key', $field);
        if (($column['sortable'] ?? false) !== true) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    /**
     * @return array<int, string|int>
     */
    public function currentPageKeys(): array
    {
        $records = $this->records();

        $items = $records instanceof LengthAwarePaginator ? $records->items() : $records;

        return collect($items)->map(fn ($row) => data_get($row, $this->rowKey))->filter(fn ($v) => $v !== null)->values()->all();
    }

    /**
     * @return LengthAwarePaginator<int, mixed>|array<int, mixed>
     */
    public function records(): LengthAwarePaginator|array
    {
        if (is_array($this->rows)) {
            $collection = collect($this->rows);

            if (filled($this->search) && $this->searchable !== []) {
                $term = mb_strtolower($this->search);
                $collection = $collection->filter(function ($row) use ($term) {
                    foreach ($this->searchable as $field) {
                        $value = data_get($row, $field);
                        if (is_scalar($value) && str_contains(mb_strtolower((string) $value), $term)) {
                            return true;
                        }
                    }

                    return false;
                });
            }

            foreach ($this->filters as $key => $value) {
                if ($value === '' || $value === '__all__') {
                    continue;
                }
                $collection = $collection->filter(fn ($row): bool => (string) data_get($row, $key) === (string) $value);
            }

            if ($this->sortField) {
                $descending = $this->sortDirection === 'desc';
                $collection = $collection->sortBy(fn ($row) => data_get($row, $this->sortField), SORT_NATURAL, $descending);
            }

            $page = $this->getPage();
            $total = $collection->count();
            $items = $collection->forPage($page, $this->perPage)->values();

            return new \Illuminate\Pagination\LengthAwarePaginator($items, $total, $this->perPage, $page, [
                'path' => request()->url(),
                'query' => request()->query(),
            ]);
        }

        if (! $this->model || ! class_exists($this->model)) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $this->perPage);
        }

        $query = $this->model::query();

        if (filled($this->search) && $this->searchable !== []) {
            $term = $this->search;
            $query->where(function (Builder $builder) use ($term): void {
                foreach ($this->searchable as $field) {
                    $builder->orWhere($field, 'like', '%'.$term.'%');
                }
            });
        }

        foreach ($this->filters as $key => $value) {
            if ($value === '' || $value === '__all__') {
                continue;
            }
            $query->where($key, $value);
        }

        if ($this->sortField) {
            $column = collect($this->columns)->firstWhere('key', $this->sortField);
            if (($column['sortable'] ?? false) === true) {
                $direction = $this->sortDirection === 'desc' ? 'desc' : 'asc';
                $query->orderBy($this->sortField, $direction);
            }
        }

        return $query->paginate($this->perPage);
    }

    public function render(): View
    {
        return view('livewire.ui.data-table', [
            'records' => $this->records(),
        ]);
    }
}
