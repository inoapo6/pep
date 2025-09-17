<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
#[Title('Select a Date & Time - Calendly')]
#[Layout('layouts.app')]
class Calendar extends Component
{
    protected $listeners = ['nextPage'=>'nextPage'];
    #[Url]
    public $date;
    #[Url(keep: true)]
    public $back = 1;
    #[Url(keep: true)]
    public $month;
    public $type;
    public $agent;
    public $timezone;
    public $timezoneName;
    public function mount($type)
    {
        $this->month ??= Carbon::now()->format('Y-m');
        $this->type = $type;
        $this->agent = AGENT_INFO['slug'];
    }

    public function nextPage($date,$time)
    {
        session()->put('timezone', $this->timezoneName);
        return $this->redirect(route('agent.event',[
            'agent' => $this->agent,
            'type' => $this->type,
            'datetime' => $date.'T'.$time.$this->timezone,
            'back' => $this->back,
            'month' => $this->month,
            'date' => $this->date
        ]),true);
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
        return view('livewire.calendar')->with([
            'option' => $option
        ]);
    }
}
