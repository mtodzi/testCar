<?php

namespace App\Livewire\Employees;

use App\Models\Position;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;


class CreateEmployee extends Component
{
    #[Validate('required', 'string')]
    public $name = '';

    #[Validate('required', 'string', 'lowercase', 'email', 'max:255')]
    public string $email = '';

    #[Validate('required', 'string', 'confirmed')]
    public string $password = '';

    #[Validate('required', 'string', 'current_password')]
    public string $password_confirmation = '';

    #[Validate('required', 'integer')]
    public int $position_id = 0;




    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'position_id' => $this->position_id
        ]);

        session()->flash('status', 'The Employee has been successfully added.');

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
        return view('livewire.employees.create-employee', ['positions' => $positions_selects]);
    }
}


