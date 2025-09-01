<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Enter Booking Details - Calendly')]
#[Layout('layouts.app')]
class Event extends Component
{
    public $type;
    public $agent;
    public $datetime;
    public $timeSlotMenuString;
    public $timezoneSlotMenuString;

    public function mount($agent, $type,$datetime): void
    {
        $this->type = $type;
        $this->agent = $agent;
        $this->datetime = $datetime;
        $this->timeSlotMenuString = $this->generateTimeSlotMenuString($this->datetime);
        $this->timezoneSlotMenuString = session()->get('timezone');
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
