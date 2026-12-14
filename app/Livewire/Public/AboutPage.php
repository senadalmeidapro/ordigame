<?php

namespace App\Livewire\Public;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('À propos')]
class AboutPage extends Component
{
    public function render(): View
    {
        return view('livewire.public.about-page');
    }
}
