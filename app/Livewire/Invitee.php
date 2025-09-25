<?php

namespace App\Livewire;

use App\Models\AgentOption;
use Illuminate\Support\Facades\Validator;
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
    public $guestEnabled;
    public $state = [];
    public function mount($type,$uuid): void
    {
        $this->statusCheck();
        $this->type = $type;
        $this->agent = getAgentSlug();
        $this->uuid = $uuid;
        $this->data = session()->get('invitee_data_'.$this->uuid, null);
        if (is_null($this->data) || empty($this->data)) {
             $this->redirect(
                route('agent.calendar', [
                    'agent' => getAgentSlug(),
                    'type'  => $this->type,
                ]),
                true
            );
        }
        $this->facebookEnable = false;
        $this->guestEnabled = false;
        $this->initState();
        $this->dispatch('user-login-response');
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
    function guestEnabledFn()
    {
        $this->guestEnabled = true;
    }
    public function statusCheck()
    {
        $this->webStatus = env('WEBSITE_STATUS') == '1' ? true :false;
        if ($this->webStatus == 0){
            $this->dispatch('clear-all');
        }
    }
    function enableFacebookLogin()
    {
        $validator = Validator::make($this->state,[
            'name' => ['required', 'string','max:255'],
            'email' => ['required', 'string','email','max:255']
        ])->validate();
        $key = 'invitee_data_'.$this->uuid;
        $data = session($key, []);
        $data = array_merge($data, [
            'name'  => $this->state['name'],
            'email' => $this->state['email'],
            'notes' => $this->state['notes'],
            'guest' => $this->guestEnabled ? $this->state['guest'] : null,
        ]);
        session([$key => $data]);
        $this->data = $data;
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
        $this->btnSpin = true;
        $this->dispatch('show-login-progress');

    }

    public function codeSubmit()
    {
        $this->btnSpin = true;
        $this->dispatch('code-submit');
    }
    public function codeSubmitMobile()
    {
        $this->btnSpin = true;
        $this->dispatch('code-submit-mobile');
    }

    public function openChat()
    {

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
        return view('livewire.invitee')->with([
            'option' => $option,
            'data' => $this->data
        ]);
    }
}
