<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Tentang Aplikasi - DAM Ponpes')]
#[Layout('Livewire.layout.App')]
class About extends Component
{
    public function render()
    {
        return view('Livewire.section.About');
    }
}
