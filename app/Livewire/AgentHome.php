<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Calendly - '.AGENT_INFO['name'])]
#[Layout('layouts.app')]
class AgentHome extends Component
{
    public $date;
    public function render()
    {
        $options = AgentOption::all();
        return view('livewire.agent-home')->with([
            'options'=>$options
        ]);
    }
}
