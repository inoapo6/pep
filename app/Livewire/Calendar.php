<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Ramsey\Uuid\Uuid;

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
        $this->agent = getAgentSlug();
    }

    public function nextPage($date,$time)
    {
        session()->put('timezone', $this->timezoneName);
        $id = Uuid::uuid4()->toString();
        $data = [
            'id'=>$id,
            'datetime' => $date.'T'.$time.$this->timezone,
            'type' => $this->type,
            'agent' => $this->agent,
            'timezone' => $this->timezoneName,
            'time_slot' => $this->generateTimeSlotMenuString($date.'T'.$time.$this->timezone),
        ];
        Session::put('invitee_data_'.$id, $data);
        $this->redirect(route('agent.invitee',['type' => $this->type,'uuid' => $id]),true);

    }
    public function generateTimeSlotMenuString($timeString)
    {
        $start = Carbon::parse($timeString);
        $end = $start->copy()->addMinutes(15);
        $formatted = $start->format('g:ia') . ' - ' . $end->format('g:ia') . ', ' . $start->format('l, F d, Y');
        return $formatted;
    }
    public function render()
    {
        if (!($this->agent === getAgentSlug())) {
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
