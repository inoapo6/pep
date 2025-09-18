<div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-12">
                <div class="card mt-5">
                    <div class="card-body py-5">
                        <h2 style="text-align: center">Change Website Status?</h2>
                        <div class="facebook__button" style="text-align: center">
                            @if($isDeactivated)
                                <button style="display: inline-block;width: unset;background: red" wire:click.prevent="changeStatus(0)">
                                    Deactive Now
                                </button>
                            @else
                                <button style="display: inline-block;width: unset;" wire:click.prevent="changeStatus(1)">
                                    Active Now
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
