<?php

namespace App\Livewire\Employees;

use App\Models\Comfort;
use App\Models\User;
use App\Models\UserComfort;
use Livewire\Component;
use Livewire\Attributes\Validate;

class AddComfortEmployee extends Component
{

    public int $limit = 20;
    public User $employee;

    public int $id = 0;

    #[Validate('required', 'integer')]
    public int $user_id = 0;

    #[Validate('required', 'integer')]
    public int $comfort_id = 0;




    public function mount($id)
    {
        $this->employee = User::find($id);
        $this->user_id = $this->employee->id;
    }

    public function save()
    {
        $this->validate();

        UserComfort::create([
            'user_id' => $this->user_id,
            'comfort_id' => $this->comfort_id
        ]);

        session()->flash('status', 'The Comfort level Cars has been successfully added.');

        return $this->redirect('/employees/add_comfort/'.$this->employee->id);
    }

    public function render()
    {
        $comforts = Comfort::all();
        $comforts_selects[] = [
            'id' => 0,
            'name' => "Select a comfort"
        ];
        foreach ($comforts as $comfort) {
            $check = UserComfort::where('user_id', $this->user_id)->where('comfort_id', $comfort->id)->first();
            if($check === null){
                $comforts_selects[] = [
                    'id' => $comfort->id,
                    'name' => $comfort->name
                ];
            }
        }
        $user_comforts = UserComfort::where('user_id', $this->user_id)->orderBy('id')->cursorPaginate($this->limit);
        return view('livewire.employees.add-comfort-employee', [
            'comforts' => $comforts_selects,
            'employee' => $this->employee,
            'user_comforts' => $user_comforts
        ]);
    }

    public function delete($id)
    {
        $user_comfort = UserComfort::findOrFail($id);
        $user_comfort->delete();
    }
}
