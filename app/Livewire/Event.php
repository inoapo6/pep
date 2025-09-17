<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;

#[Title('Enter Booking Details - Calendly')]
#[Layout('layouts.app')]
class Event extends Component
{
    public $type;
    public $agent;
    public $datetime;
    public $timeSlotMenuString;
    public $timezoneSlotMenuString;
    public $state = [];
    public $guestEnabled;

    public function mount( $type,$datetime): void
    {
        $this->type = $type;
        $this->agent = AGENT_INFO['slug'];
        $this->datetime = $datetime;
        $this->timeSlotMenuString = $this->generateTimeSlotMenuString($this->datetime);
        $this->timezoneSlotMenuString = session()->get('timezone');
        $this->guestEnabled = false;
        $this->initState();
    }

    function guestEnabledFn()
    {
        $this->guestEnabled = true;
    }
    public function initState()
    {
        $this->state = [
            'name' => '',
            'email' => '',
            'notes' => '',
            'guest' => '',
        ];
    }
    public function getTimezoneName($timeString)
    {
        $carbon = new Carbon($timeString, null);
        $timezoneName = timezone_name_from_abbr('', $carbon->getOffset(), 0);
        return $timezoneName;
    }
    public function generateTimeSlotMenuString($timeString)
    {
        $start = Carbon::parse($timeString);
        $end = $start->copy()->addMinutes(15);
        $formatted = $start->format('g:ia') . ' - ' . $end->format('g:ia') . ', ' . $start->format('l, F d, Y');
        return $formatted;
    }

    public function store()
    {
        $validator = Validator::make($this->state,[
            'name' => ['required', 'string','max:255'],
            'email' => ['required', 'string','email','max:255']
        ])->validate();
        sleep(10);
        $id = Uuid::uuid4()->toString();
        $data = [
            'id'=>$id,
            'name' => $this->state['name'],
            'email' => $this->state['email'],
            'notes' => $this->state['notes'],
            'guest' => $this->guestEnabled ? $this->state['guest'] : null,
            'datetime' => $this->datetime,
            'type' => $this->type,
            'agent' => $this->agent,
            'timezone' => $this->timezoneSlotMenuString,
            'time_slot' => $this->timeSlotMenuString,
        ];
        Session::put('invitee_data_'.$id, $data);
        $this->redirect(route('agent.invitee',['type' => $this->type,'uuid' => $id]),true);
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
