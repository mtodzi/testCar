<?php

namespace App\Livewire\Employees;

use App\Models\ApplicationCar;
use App\Models\Car;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Validate;

class ApplicationCarEmployee extends Component
{
    public User $employee;
    public array $cars = [];
    public array $application_cars_busy = [];

    #[Validate('required', 'string')]
    public string $start_date;
    #[Validate('required', 'string')]
    public string $end_date;

    public string $min;
    public string $max;



    public function mount($id)
    {
        $this->employee = User::find($id);
        $this->min = Carbon::now()->format("Y-m-d\TH:i");
        $this->max = Carbon::now()->addDays(5)->format("Y-m-d\TH:i");
    }

    public function get_available_cars()
    {
        $this->validate();

        // Сбрасываем массивы перед новым поиском
        $this->cars = [];
        $this->application_cars_busy = [];

        $start_date = Carbon::createFromFormat("Y-m-d\TH:i", $this->start_date);
        $end_date = Carbon::createFromFormat("Y-m-d\TH:i", $this->end_date);

        $user_level_comforts = $this->employee->userComforts;
        $comfort_ids = $user_level_comforts->pluck('comfort_id')->toArray();

        // Получаем машины, которые НЕ заняты в указанный период
        $available_cars = Car::whereIn('comfort_id', $comfort_ids)
            ->whereDoesntHave('application_cars', function ($query) use ($start_date, $end_date) {
                $query->where(function ($q) use ($start_date, $end_date) {
                    $q->where('status', 'open')
                        ->where('start_date', '<', $end_date)
                        ->where('end_date', '>', $start_date);
                });
            })
            ->orderBy('id')
            ->get();

        $this->cars = $available_cars->all();

        // Для информации можно получить и занятые машины
        $this->application_cars_busy = ApplicationCar::where('status', 'open')->whereIn('car_id', function ($query) use ($comfort_ids) {
            $query->select('id')->from('cars')->whereIn('comfort_id', $comfort_ids);
        })->where(function ($query) use ($start_date, $end_date) {
            $query->where('start_date', '<', $end_date)
                  ->where('end_date', '>', $start_date);
        })->with('car')->get()->all();
    }

    public function save($id)
    {
        $this->validate();
        $start_date = Carbon::createFromFormat("Y-m-d\TH:i", $this->start_date);
        $end_date = Carbon::createFromFormat("Y-m-d\TH:i", $this->end_date);

        ApplicationCar::create([
            'start_date' => $start_date,
            'end_date' => $end_date,
            'status' => 'open',
            'car_id' => $id,
            'user_id' => $this->employee->id,
        ]);

        session()->flash('status', 'You have borrowed the car.');

        return $this->redirect('/employees/application_car/'.$this->employee->id);
    }

    public function render()
    {
        return view('livewire.employees.application-car-employee',[
            'employee' => $this->employee,
            'cars' => $this->cars,
            'application_cars_busy' => $this->application_cars_busy
        ]);
    }
}
