<?php

namespace App\Livewire\Employees;

use App\Models\User;
use Livewire\Component;

class IndexEmployee extends Component
{
    public int $limit = 20;

    public function render()
    {
        $employees = User::orderBy('id')->cursorPaginate($this->limit);
        return view('livewire.employees.index-employee', ['employees' => $employees]);
    }
}
