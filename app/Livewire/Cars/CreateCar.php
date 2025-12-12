<?php

namespace App\Livewire\Cars;

use App\Models\Car;
use App\Models\Comfort;
use Livewire\Component;
use Livewire\Attributes\Validate;

class CreateCar extends Component
{
    #[Validate('required', 'string')]
    public $name = '';

    #[Validate('required', 'integer')]
    public int $comfort_id = 0;

    public function save()
    {
        $this->validate();

        Car::create([
            'name' => $this->name,
            'comfort_id' => $this->comfort_id,
        ]);

        session()->flash('status', 'The Car has been successfully added.');

        return $this->redirect('/cars/index');
    }

    public function render()
    {
        $comforts = Comfort::all();
        $comfort_selects[] = [
            'id' => 0,
            'name' => "Select a car"
        ];
        foreach ($comforts as $comfort) {
            $comfort_selects[] = [
                'id' => $comfort->id,
                'name' => $comfort->name
            ];
        }
        return view('livewire.cars.create-car', ['comforts' => $comfort_selects]);
    }
}

