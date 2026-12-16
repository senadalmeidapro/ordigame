<?php

namespace App\Livewire\Public;

use App\Models\Catalog\Product;
use App\Models\Catalog\Category;
use App\Models\Catalog\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Catalogue')]
class LibraryPage extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'category', except: '')]
    public string $category = '';

    #[Url(as: 'tag', except: '')]
    public string $genre = '';

    #[Url(as: 'sort', except: 'newest')]
    public string $sort = 'newest';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingGenre(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $slug): void
    {
        $this->category = $slug;
        $this->resetPage();
    }

    public function selectGenre(string $slug): void
    {
        $this->genre = $slug;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->category = '';
        $this->genre = '';
        $this->search = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $productsQuery = Product::query()->readyForCatalog()->with('media');

        if (filled($this->search)) {
            $search = trim($this->search);

            $productsQuery->where(fn (Builder $query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('summary', 'like', "%{$search}%"));
        }

        if (filled($this->category)) {
            $productsQuery->whereHas('categories', fn (Builder $query) => $query->where('categories.slug', $this->category));
        }

        if (filled($this->genre)) {
            $productsQuery->whereHas('genres', fn (Builder $query) => $query->where('genres.slug', $this->genre));
        }

        match ($this->sort) {
            'price-low' => $productsQuery->orderBy('price_amount')->orderBy('title'),
            'price-high' => $productsQuery->orderByDesc('price_amount')->orderBy('title'),
            'title' => $productsQuery->orderBy('title'),
            'popular' => $productsQuery->withCount('orderItems')->orderByDesc('order_items_count')->latest('created_at'),
            default => $productsQuery->latest('created_at'),
        };

        return view('livewire.public.library-page', [
            'categories' => Category::query()
                ->whereHas('products')
                ->withCount('products')
                ->orderBy('name')
                ->limit(12)
                ->get(),
            'genres' => Genre::query()
                ->whereHas('products')
                ->withCount('products')
                ->orderBy('name')
                ->limit(12)
                ->get(),
            'featuredProducts' => Product::query()
                ->readyForCatalog()
                ->with(['media', 'publisher', 'categories', 'genres'])
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'latestProducts' => Product::query()
                ->readyForCatalog()
                ->with('media')
                ->latest('created_at')
                ->limit(10)
                ->get(),
            'products' => $productsQuery->paginate(24),
        ]);
    }
}
