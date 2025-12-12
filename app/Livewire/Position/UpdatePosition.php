<?php

namespace App\Livewire\Position;

use App\Models\Position;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Url;

class UpdatePosition extends Component
{
    #[Url]
    public Position $position;

    #[Validate('required', 'string')]
    public $name = '';

    public function mount($id)
    {
        $position = Position::find($id);
        $this->position = $position;
        $this->name = $position->name;
    }

    public function save()
    {
        $this->validate();

        $this->position->name = $this->name;
        $this->position->save();

        session()->flash('status', 'The position has been successfully update.');

        return $this->redirect('/position/index');
    }

    public function render()
    {

        return view('livewire.position.update-position');
    }
}
