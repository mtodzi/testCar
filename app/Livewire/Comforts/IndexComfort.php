<?php

namespace App\Livewire\Comforts;

use App\Models\Comfort;
use Livewire\Component;

class IndexComfort extends Component
{
    public int $limit = 20;

    public function render()
    {
        $comforts = Comfort::orderBy('id')->cursorPaginate($this->limit);
        return view('livewire.comforts.index-comfort', ['comforts' => $comforts]);
    }
}
