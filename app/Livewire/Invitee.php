<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Confirmed - Calendly')]
#[Layout('layouts.app')]
class Invitee extends Component
{

    public $agent;
    public $type;
    public $uuid;
    public $data;
    public function mount($agent,$type,$uuid): void
    {
        $this->type = $type;
        $this->agent = $agent;
        $this->uuid = $uuid;
        $this->data = session()->get('invitee_data_'.$this->uuid, null);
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
        if (empty($this->data)) {
            $this->redirect(route('agent.calendar',['agent'=>AGENT_INFO['slug'],'type' => $this->type]),true);
        }
        dd($this->data);
        return view('livewire.invitee');
    }
}
