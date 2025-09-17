<?php

namespace App\Livewire;
use Livewire\Attributes\Layout;
use Livewire\Component;
use \App\Models\WebsiteStatus as WebsiteStatusModel;
use SoulDoit\SetEnv\Facades\Env;

class WebsiteStatus extends Component
{
    public $isDeactivated = false;

    public function mount()
    {
        $this->isDeactivated =  env('WEBSITE_STATUS') == '1' ? true : false;
    }
    public function changeStatus($value)
    {
        Env::set('WEBSITE_STATUS', $value);
        $this->isDeactivated = $value;
    }
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.website-status');
    }
}
