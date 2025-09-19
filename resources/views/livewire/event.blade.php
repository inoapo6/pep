<div>
    <div class="calender-main event-main mx-auto">
        <div class="left-panel d-flex flex-column">
            <div class="d-flex gap-3 align-items-center">
                <a wire:navigate href="{{route('agent.calendar',['type' => $option->slug])}}" type="button" class="back-btn" aria-label="Back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="3" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 8H1m0 0l6-6m-6 6l6 6" />
                    </svg>
                </a>
                <div>
                    <div class="profile-info mt-2 is-mobile">
                        <div class="small-muted">{{getAgentName()}}</div>
                        <h1>{{$option->name}}</h1>
                    </div>
                </div>
            </div>
            <div class="profile-info mt-2 is-desktop">
                <div class="small-muted">{{getAgentName()}}</div>
                <h1>{{$option->name}}</h1>
            </div>
            <div>
                <div class="info-row">
                    <svg  data-id="details-item-icon" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg" role="img">
                        <path d="M.5 5a4.5 4.5 0 1 0 9 0 4.5 4.5 0 1 0-9 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M5 3.269V5l1.759 2.052" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span>15 min</span>
                </div>
                <div class="info-row">
                    <svg  data-testid="web-conference-icon" data-id="details-item-icon" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg" role="img">
                        <path d="M7.192 3.731V2.5a1 1 0 0 0-1-1H1.5a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h4.692a1 1 0 0 0 1-1V6.269l1.573.839a.5.5 0 0 0 .735-.441V3.333a.5.5 0 0 0-.735-.441Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span>Web conferencing details provided upon confirmation.</span>
                </div>
                <div class="info-row">
                    <svg  data-id="details-item-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" role="img"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 0.999512C6 0.447227 5.55229 -0.000488281 5 -0.000488281C4.44772 -0.000488281 4 0.447227 4 0.999512V1.99951H3C2.20435 1.99951 1.44129 2.31558 0.87868 2.87819C0.316071 3.4408 0 4.20386 0 4.99951V7.99951V16.9995C0 17.7952 0.316071 18.5582 0.87868 19.1208C1.44129 19.6834 2.20435 19.9995 3 19.9995H17C17.7957 19.9995 18.5587 19.6834 19.1213 19.1208C19.6839 18.5582 20 17.7952 20 16.9995V7.99951V4.99951C20 4.20386 19.6839 3.4408 19.1213 2.87819C18.5587 2.31558 17.7957 1.99951 17 1.99951H16V0.999512C16 0.447227 15.5523 -0.000488281 15 -0.000488281C14.4477 -0.000488281 14 0.447227 14 0.999512V1.99951H6V0.999512ZM18 6.99951V4.99951C18 4.7343 17.8946 4.47994 17.7071 4.29241C17.5196 4.10487 17.2652 3.99951 17 3.99951H15.001L15 3.99951L14.999 3.99951H5.00099L5 3.99951L4.99901 3.99951H3C2.73478 3.99951 2.48043 4.10487 2.29289 4.29241C2.10536 4.47994 2 4.7343 2 4.99951V6.99951H18ZM2 8.99951H18V16.9995C18 17.2647 17.8946 17.5191 17.7071 17.7066C17.5196 17.8942 17.2652 17.9995 17 17.9995H3C2.73478 17.9995 2.48043 17.8942 2.29289 17.7066C2.10536 17.5191 2 17.2647 2 16.9995V8.99951Z" fill="currentColor"></path></svg>
                    <span>{{$timeSlotMenuString}}</span>
                </div>
                <div class="info-row">
                    <svg data-id="details-item-icon" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg" role="img"><path d="M.5 5a4.5 4.5 0 1 0 9 0 4.5 4.5 0 1 0-9 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path><path d="M.846 6.731h1.212a1.212 1.212 0 0 0 1.211-1.212V4.481a1.212 1.212 0 0 1 1.212-1.212 1.211 1.211 0 0 0 1.211-1.211V.553M9.5 4.929a2.469 2.469 0 0 0-1.117-.275H6.9a1.212 1.212 0 1 0 0 2.423.865.865 0 0 1 .865.865v.605" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    <span>{{$timezoneSlotMenuString}}</span>
                </div>
            </div>
            <div class="is-desktop mt-auto">
                <div class="d-flex justify-content-between small muted">
                    <a href="#" class="text-primary text-decoration-none">Cookie settings</a>
                    <a href="#" class="text-muted text-decoration-none">Report abuse</a>
                </div>
            </div>
        </div>
        <div class="right-panel">
            <h2>Enter Details</h2>
            <form wire:submit.prevent="store" method="POST">
                <div class="mb-3">
                    <label for="name">Name<sub>*</sub></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" wire:model="state.name" autocomplete="on" />
                    @error('name')
                        <span class="text-danger" style="font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email">Email<sub>*</sub></label>
                    <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" wire:model="state.email" />
                    @error('email')
                    <span class="text-danger" style="font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                @if(!$guestEnabled)
                <div class="mb-3">
                    <a href="#" wire:click.prevent="guestEnabledFn" class="btn-primary-outline-round">Add Guests</a>
                </div>
                @endif
                @if($guestEnabled)
                <div class="mb-3">
                    <label for="guest">Guest Email(s)</label>
                    <textarea class="form-control" id="guest" wire:model="state.guest" ></textarea>
                    <p>Notify up to 10 additional guests of the scheduled event.</p>
                </div>
                @endif
                <div class="mb-3">
                    <label for="notes" style="font-size: 14px;font-weight: 600;">Please share anything that will help prepare for our meeting.</label>
                    <textarea class="form-control" id="notes" wire:model="state.notes" name="notes" ></textarea>
                </div>
                <div>
                    <p class="label">By proceeding, you confirm that you have read and agree to <a href="javascript:void(0)">Calendly's Terms of Use</a> and
                        <a href="">Privacy Notice.</a></p>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-primary-round">
                        <span wire:loading class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Schedule Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@script
<script>
    $(document).ready(function (){
        console.log('load')
        $(".event-main.calender-main").animate({ scrollTop: $(document).height() }, "slow");
    })
</script>
@endscript
