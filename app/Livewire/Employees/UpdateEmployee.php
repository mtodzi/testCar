<?php

namespace App\Livewire\Employees;

use App\Models\Position;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

class UpdateEmployee extends Component
{
    public User $employee;

    #[Validate('required', 'string')]
    public $name = '';

    #[Validate('required', 'string', 'lowercase', 'email', 'max:255')]
    public string $email = '';

    #[Validate('required', 'integer')]
    public int $position_id = 0;

    public function mount($id)
    {
        $this->employee = User::find($id);
        $this->name = $this->employee->name;
        $this->email = $this->employee->email;
        $this->position_id = is_null($this->employee->position_id)?0:$this->employee->position_id;
    }

    public function save()
    {
        $this->validate();

        $this->employee->name = $this->name;
        $this->employee->email = $this->email;
        $this->employee->position_id = $this->position_id;
        $this->employee->save();

        session()->flash('status', 'The position has been successfully update.');

        return $this->redirect('/employees/index');
    }

    public function render()
    {
        $positions = Position::all();
        $positions_selects[] = [
            'id' => 0,
            'name' => "Select a position"
        ];
        foreach ($positions as $position) {
            $positions_selects[] = [
                'id' => $position->id,
                'name' => $position->name
            ];
        }
        return view('livewire.employees.update-employee', ['positions' => $positions_selects]);
    }
}
