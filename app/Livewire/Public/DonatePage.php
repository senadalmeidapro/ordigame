<?php

namespace App\Livewire\Public;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Faire un don')]
class DonatePage extends Component
{
    public function render(): View
    {
        return view('livewire.public.donate-page');
    }
}
