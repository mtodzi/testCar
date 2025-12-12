<?php

namespace App\Livewire\Cars;

use App\Models\Car;
use App\Models\Comfort;
use Livewire\Component;
use Livewire\Attributes\Validate;

class UpdateCar extends Component
{
    public Car $car;

    #[Validate('required', 'string')]
    public $name = '';

    #[Validate('required', 'integer')]
    public int $comfort_id = 0;

    public function mount($id)
    {
        $this->car = Car::find($id);
        $this->name = $this->car->name;
        $this->comfort_id = $this->car->comfort_id;
    }

    public function save()
    {
        $this->validate();

        $this->car->name = $this->name;
        $this->car->comfort_id = $this->comfort_id;
        $this->car->save();

        session()->flash('status', 'The Car has been successfully update.');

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
        return view('livewire.cars.update-car', ['comforts' => $comfort_selects]);
    }
}
