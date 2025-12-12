<?php

namespace App\Livewire\Comforts;

use App\Models\Comfort;
use Livewire\Component;
use Livewire\Attributes\Validate;

class UpdateComfort extends Component
{
    public Comfort $comfort;

    #[Validate('required', 'number')]
    public $level = '';
    #[Validate('required', 'string')]
    public $name = '';

    public function mount($id)
    {
        $this->comfort = Comfort::find($id);
        $this->level =  $this->comfort->level;
        $this->name = $this->comfort->name;
    }

    public function save()
    {
        $this->validate();

        $this->comfort->level = $this->level;
        $this->comfort->name = $this->name;
        $this->comfort->save();

        session()->flash('status', 'The comfort has been successfully update.');

        return $this->redirect('/comforts/index');
    }

    public function render()
    {
        return view('livewire.comforts.update-comfort');
    }
}
