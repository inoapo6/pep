<div>
    <div class="container px-0 px-lg-3">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="home-box">
                    <div class="card">
                        <div class="card-body">
                            <div class="main">
                                <div class="headline">
                                    <h2 class="profile-name">{{AGENT_INFO['name']}}</h2>
                                    <p class="description">
                                        Welcome to my scheduling page. Please follow the instructions to add an event to my calendar.
                                    </p>
                                </div>
                                <div class="row row-cols-1 row-cols-md-2 g-md-5">
                                    @forelse($options as $option)
                                        <div class="col">
                                            <a href="{{route('agent.calendar',['agent' => AGENT_INFO['slug'],'type' => $option->slug])}}">
                                                <div class="event-row d-flex justify-content-between">
                                                    <div class="d-flex event-content">
                                                        <div class="event-circle {{$option->color}}"></div>
                                                        <p class="event-label">{{$option->name}}</p>
                                                    </div>
                                                    <div class="arrow-icon">
                                                        <i class="bi bi-caret-right-fill"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                            <a href="javascript:void(0)" class="cookie-settings">Cookie settings</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
