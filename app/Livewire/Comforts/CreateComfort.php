<?php

namespace App\Livewire\Comforts;

use App\Models\Comfort;
use Livewire\Component;
use Livewire\Attributes\Validate;

class CreateComfort extends Component
{
    #[Validate('required', 'number')]
    public $level = '';
    #[Validate('required', 'string')]
    public $name = '';

    public function save()
    {
        $this->validate();

        Comfort::create([
            'level' => $this->level,
            'name' => $this->name,
        ]);

        session()->flash('status', 'The comfort has been successfully added.');

        return $this->redirect('/comforts/index');
    }

    public function render()
    {
        return view('livewire.comforts.create-comfort');
    }
}
