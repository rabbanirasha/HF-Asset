<?php

namespace App\Livewire;

use Livewire\Component;
// use Livewire\Attributes\On;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Chart extends Component
{
    public $dataset_x,$dataset_y, $chart_title;

    public function render(){
        return view('livewire.chart');
    }
}
