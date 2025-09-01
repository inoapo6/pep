<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Enter Booking Details - Calendly')]
#[Layout('layouts.app')]
class Event extends Component
{
    public $type;
    public $agent;
    public function mount($agent, $type): void
    {
        $this->type = $type;
        $this->agent = $agent;
    }
    public function render()
    {
        if (!($this->agent === AGENT_INFO['slug'])) {
            abort(404);
        }
        $option = AgentOption::where('slug', $this->type)->first();
        if (empty($option)) {
            abort(404);
        }
        return view('livewire.event')->with([
            'option' => $option
        ]);
    }
}
