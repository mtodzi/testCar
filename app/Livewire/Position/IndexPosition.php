<?php

namespace App\Livewire\Position;

use App\Models\Position;
use Livewire\Component;

class IndexPosition extends Component
{

    public int $limit = 20;

    public function render()
    {
        $positions = Position::orderBy('id')->cursorPaginate($this->limit);
        return view('livewire.position.index-position', [
            'positions' => $positions
        ]);
    }
}

