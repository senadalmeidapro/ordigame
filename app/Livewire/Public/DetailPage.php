<?php

namespace App\Livewire\Public;

use App\Models\Catalog\Product;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DetailPage extends Component
{
    public Product $product;

    public function mount(string $slug): void
    {
        $this->product = Product::query()
            ->where('slug', $slug)
//            ->where('status', ProductStatus::Published->value)
            ->firstOrFail();
    }

    public function render(): View
    {
        $this->product->loadMissing('publisher', 'categories', 'genres', 'systemRequirements.platform', 'media');

        $categoryIds = $this->product->categories->modelKeys();
        $genreIds = $this->product->genres->modelKeys();

        $relatedProducts = collect();

        if ($categoryIds !== [] || $genreIds !== []) {
            $relatedProducts = Product::query()
                ->with('media')
                ->whereKeyNot($this->product->getKey())
                ->where(function ($query) use ($categoryIds, $genreIds): void {
                    if ($categoryIds !== []) {
                        $query->whereHas('categories', fn ($categories) => $categories->whereIn('categories.id', $categoryIds));
                    }

                    if ($genreIds !== []) {
                        $query->orWhereHas('genres', fn ($genres) => $genres->whereIn('genres.id', $genreIds));
                    }
                })
                ->latest('created_at')
                ->limit(8)
                ->get();
        }

        return view('livewire.public.detail-page', [
            'product' => $this->product,
            'screenshots' => $this->product->getMedia('screenshots'),
            'relatedProducts' => $relatedProducts,
            'reviews' => $this->product->reviews()
//                ->where('status', ReviewStatus::Published->value)
//                ->latest('published_at')
                ->latest('created_at')
                ->get(),
        ])->title($this->product->title);
    }
}
