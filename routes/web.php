<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('agent.home',['agent'=>AGENT_INFO['slug']]);
});
Route::get('{agent}',\App\Livewire\AgentHome::class)->name('agent.home');
Route::get('{agent}/{type}',\App\Livewire\Calendar::class)->name('agent.calendar');
Route::get('{agent}/{type}/{datetime}',\App\Livewire\Event::class)->name('agent.event');
Route::get('{agent}/{type}/invitees/{uuid}',\App\Livewire\Invitee::class)->name('agent.invitee');
