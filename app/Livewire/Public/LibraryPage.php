<?php

namespace App\Livewire\Public;

use App\Enums\Catalog\ProductStatus;
use App\Models\Catalog\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Catalogue')]
class LibraryPage extends Component
{
    use WithPagination;

    public function render(): View
    {
        return view('livewire.public.library-page', [
            'products' => Product::query()
                ->with('media')
//                ->where('status', ProductStatus::Published->value)
//                ->whereNotNull('published_at')
//                ->latest('published_at')
                ->paginate(24),
        ]);
    }
}
