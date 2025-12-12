<?php

namespace App\Livewire\Cars;

use App\Models\Car;
use Livewire\Component;

class IndexCar extends Component
{
    public int $limit = 20;

    public function render()
    {
        $cars = Car::orderBy('id')->cursorPaginate($this->limit);
        return view('livewire.cars.index-car', ['cars' => $cars]);
    }
}
