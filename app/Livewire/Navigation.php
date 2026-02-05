<?php

namespace App\Livewire;

use Livewire\Component;

class Navigation extends Component
{
    public $activeItem = '';

    public function mount()
    {
        $this->activeItem = request()->path(); // Set initial active item based on URL
    }

    public function setActive($menuUrl)
    {
        $this->activeItem = $menuUrl;
    }

    public function render()
    {
        return view('layouts.app');
    }
}
