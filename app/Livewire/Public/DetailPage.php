<?php

namespace App\Livewire\Public;

use App\Models\Catalog\Product;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DetailPage extends Component
{
    public Product $product;

    public function mount(string $slug): void
    {
        $this->product = Product::query()
            ->readyForCatalog()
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
                ->readyForCatalog()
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
            'descriptionHtml' => RichContentRenderer::make($this->product->description)
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsVisibility('public')
                ->toHtml(),
            'trailer' => $this->product->getFirstMedia('trailers'),
            'gameplays' => $this->product->getMedia('gameplay'),
            'artworks' => $this->product->getMedia('artworks')
                ->merge($this->product->getMedia('screenshots'))
                ->take(6)
                ->values(),
            'complementaryMedia' => collect(['short_plays', 'videos', 'extra_media'])
                ->flatMap(fn (string $collection) => $this->product->getMedia($collection))
                ->values(),
            'relatedProducts' => $relatedProducts,
            'reviews' => $this->product->reviews()
//                ->where('status', ReviewStatus::Published->value)
//                ->latest('published_at')
                ->latest('created_at')
                ->get(),
        ])->title($this->product->title);
    }
}
