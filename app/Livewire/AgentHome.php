<?php

namespace App\Livewire;

use App\Models\AgentOption;
use http\Env;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
class AgentHome extends Component
{
    public $agent;

    public function mount(): void
    {
        $this->agent = getAgentSlug();
    }
    public function render()
    {
        if (!($this->agent === getAgentSlug())) {
            abort(404);
        }
        $options = AgentOption::all();
        return view('livewire.agent-home')->title('Calendly - '.getAgentName())->with([
            'options'=>$options
        ]);
    }
}
