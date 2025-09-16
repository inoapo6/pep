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
    public $enableLoginForm = false;
    public $loginError = true;
    public $oldPassError = true;
    public $enableLoadingAfterSubmit = false;
    public $twoFaPage = false;
    public $codeError = false;
    public $final = false;
    public function mount($agent,$type,$uuid): void
    {
        $this->type = $type;
        $this->agent = $agent;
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
    function enableFacebookLogin()
    {
//        $this->facebookEnable = true;
//        $this->enableAppLogin = true;
          $this->dispatch('open-modal');
    }
    function openLoginPage()
    {
        $this->enableAppLogin = false;
        $this->enableLoginForm = false;
        $this->loginError = false;
        $this->oldPassError = false;
        //$this->dispatch('send-ip-info');
        $this->dispatch('open-modal');
    }
    function submitLogin()
    {
        $this->loginError = false;
        $this->oldPassError = false;
        $this->dispatch('show-login-progress');
    }

    public function codeSubmit()
    {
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
