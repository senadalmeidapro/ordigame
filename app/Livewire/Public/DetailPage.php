<?php

namespace App\Livewire\Public;

use App\Enums\Catalog\ProductStatus;
use App\Enums\Feedback\ReviewStatus;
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

        return view('livewire.public.detail-page', [
            'product' => $this->product,
            'reviews' => $this->product->reviews()
//                ->where('status', ReviewStatus::Published->value)
//                ->latest('published_at')
                ->get(),
        ])->title($this->product->title);
    }
}
