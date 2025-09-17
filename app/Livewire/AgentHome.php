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
    public $agent;

    public function mount(): void
    {
        $this->agent = AGENT_INFO['slug'];
    }
    public function render()
    {
        if (!($this->agent === AGENT_INFO['slug'])) {
            abort(404);
        }
        $options = AgentOption::all();
        return view('livewire.agent-home')->with([
            'options'=>$options
        ]);
    }
}
