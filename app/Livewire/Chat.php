<?php

namespace App\Livewire;

use Livewire\Component;

class Chat extends Component
{
    public string $message = '';
    public string $id;

    public function mount(string $id) 
    {
        $this->id = $id;
    }

    public function changeMessage($value)
    {
        $this->message = $value;
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
