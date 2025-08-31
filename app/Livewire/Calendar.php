<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Select a Date & Time - Calendly')]
#[Layout('layouts.app')]
class Calendar extends Component
{
    public function render()
    {
        return view('livewire.calendar');
    }
}
