<?php

namespace App\Livewire;
use Livewire\Attributes\Layout;
use Livewire\Component;
use \App\Models\WebsiteStatus as WebsiteStatusModel;
class WebsiteStatus extends Component
{
    public $isDeactivated = false;
    public function changeStatus($value)
    {
        WebsiteStatusModel::updateOrCreate(
            ['id' => 1],
            ['status' => $value]
        );
        $this->isDeactivated = $value;
    }
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.website-status');
    }
}
