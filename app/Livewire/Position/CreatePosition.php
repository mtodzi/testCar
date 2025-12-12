<?php

namespace App\Livewire\Position;

use App\Models\Position;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreatePosition extends Component
{
    #[Validate('required', 'string')]
    public $name = '';


    public function save()
    {
        $this->validate();

        Position::create(
            $this->only(['name'])
        );

        session()->flash('status', 'The position has been successfully added.');

        return $this->redirect('/position/index');
    }

    public function render()
    {
        return view('livewire.position.create-position');
    }
}
