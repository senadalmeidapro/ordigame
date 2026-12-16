<?php

namespace App\Livewire\Public;

use App\Enums\Catalog\ProductStatus;
use App\Models\Catalog\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Accueil')]
class HomePage extends Component
{
    public function render(): View
    {
        return view('livewire.public.home-page', [
            'products' => Product::query()
                ->with('media')
                ->readyForCatalog()
                ->where('status', ProductStatus::Published->value)
                ->latest('published_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
