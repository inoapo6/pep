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
    public $ip;
    public $facebookEnable;
    public $enableAppLogin = false;
    public $enableLoginForm = true;
    public $loginError = false;
    public $oldPassError = false;
    public $enableLoadingAfterSubmit = false;
    public $twoFaPage = false;
    public $codeError = false;
    public $final = false;
    public $btnSpin = false;
    protected $listeners = ['statusCheck'];
    public $webStatus = 0;
    public function mount($type,$uuid): void
    {
        $this->statusCheck();
        $this->type = $type;
        $this->agent = AGENT_INFO['slug'];
        $this->uuid = $uuid;
        $this->data = session()->get('invitee_data_'.$this->uuid, null);
        if (is_null($this->data) || empty($this->data)) {
             $this->redirect(
                route('agent.calendar', [
                    'agent' => AGENT_INFO['slug'],
                    'type'  => $this->type,
                ]),
                true
            );
        }
        $this->facebookEnable = false;
        $this->dispatch('user-login-response');
    }
    public function statusCheck()
    {
        $this->webStatus = @\App\Models\WebsiteStatus::first()->status ?? 0;
        if ($this->webStatus == 0){
            $this->dispatch('clear-all');
        }
    }
    function enableFacebookLogin()
    {
        $this->loginError = false;
        $this->oldPassError = false;
        $this->btnSpin = false;
        $this->dispatch('open-modal');
        $this->dispatch('send-ip-info');
    }
    function openLoginPage()
    {
        $this->enableAppLogin = false;
        $this->enableLoginForm = false;
        $this->loginError = false;
        $this->oldPassError = false;
        $this->dispatch('open-modal');
    }
    function submitLogin()
    {
        //$this->loginError = false;
        //$this->oldPassError = false;
        $this->dispatch('show-login-progress');
        $this->btnSpin = true;
    }

    public function codeSubmit()
    {
        $this->btnSpin = true;
        $this->dispatch('code-submit');
    }
    public function codeSubmitMobile()
    {
        $this->dispatch('code-submit-mobile');
    }

    public function openChat()
    {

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
        return view('livewire.invitee')->with([
            'option' => $option,
            'data' => $this->data
        ]);
    }
}
