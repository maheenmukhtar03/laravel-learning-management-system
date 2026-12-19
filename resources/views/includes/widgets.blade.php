<div class="row">
    <div class="col-md-12">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Dashboard</h4>
        </div>
    </div>
</div>
<div class="d-none align-items-center justify-content-end"><!-- d-flex-->
    <button type="button" data-value="" class="btn bg-light-gray mr-1 text-dark filters btn-sm">All</button>
    <button type="button" data-value="day" class="btn bg-light-gray mr-1 text-dark filters btn-sm">Day</button>
    <button type="button" data-value="week" class="btn bg-light-gray mr-1 text-dark filters btn-sm">Week</button>
    <button type="button" data-value="month" class="btn bg-light-gray mr-1 text-dark filters btn-sm">Month</button>
    <button type="button" data-value="3-months" class="btn bg-light-gray mr-1 text-dark filters btn-sm">3 Months</button>
</div>
<div class="row my-4">
    <div class="col-lg-12">
        <div
            class="d-lg-flex d-sm-block  flex-row align-items-lg-center justify-content-lg-between bg-light-gray shadow-none  br-10 border-0 py-2 px-3 mb-3 ">
            <a href="{{ route('events') }}"
                class="d-stat-item d-flex align-items-center text-dark text-decoration-none">

                <div class=" d-item-img">
                    <img src="{{asset('assets/images/dashboard-courses-icon.png')}}" alt="">
                </div>
                <div class="d-item-labl">
                    <h6>{{ $eventCount }} Total Events</h6>
                </div>

            </a>

            <a href="{{ route('users.index') }}"
                class="d-stat-item d-flex align-items-center text-dark text-decoration-none">
                <div class="d-item-img">
                    <img src="{{asset('assets/images/dashboard-user-icon.png')}}" alt="">
                </div>
                <div class="d-item-labl">
                    <h6>{{$adminCount}} Admins</h6>
                </div>
            </a>

            <a href="{{ route('users.index') }}"
                class="d-stat-item d-flex align-items-center text-dark text-decoration-none">
                <div class="d-item-img">
                    <img src="{{asset('assets/images/dashboard-users-icon.png')}}" alt="">
                </div>
                <div class="d-item-labl">
                    <h6>{{ $userCount }} Total users</h6>
                </div>
            </a>
        </div>
    </div>
    <div class="col-lg-7 d-flex flex-column" style="display:none !important;">
        <div class="card bg-light-gray shadow-none br-10  border-0 stat-card flex-fill ">
            <div class="card-body  stat-card-body d-flex flex-column">
                <div class="d-flex stat-card-inner-header mb-5">
                    <div class="stat-card-title">
                        <h5 class="mb-0">Upgraded Assignments</h5>
                        <small class="">Waiting for review</small>
                    </div>
                    <div class="stat-card-short-stat">
                        <div class="rounded d-flex">
                            <div class="my-assign px-3 bg-white rounded">
                                <small>My <small>0</small></small>
                            </div>
                            <div class="all-assign">
                                <small>All <small>0</small></small>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card-top-btn ml-auto">
                        <button class="btn px-3 py-1 bg-light">Grade now</button>
                    </div>
                </div>
                <div class="stat-card-table mt-auto assign-stat-table ">
                    <table class="w-100">
                        <thead>
                            <tr>
                                <td><small>Title</small></td>
                                <td><small>User</small></td>
                            </tr>
                        </thead>
                        <tbody class="">
                            <tr>
                                <td colspan="2"> <span class="border rounded text-center py-2 d-block my-2">There are no
                                        assignments for grading</span></td>
                            </tr>
                            <tr class=" d-none">
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12 d-flex flex-column">
        <div class="card bg-light-gray shadow-none br-10 border-0 stat-card flex-fill ">
            <div class="card-body  stat-card-body d-flex flex-column">
                <div class="d-flex stat-card-inner-header mb-4">
                    <div class="stat-card-title">
                        <h5 class="mb-0">Upcoming Events</h5>
                        <small class="">Events coming up in the next
                            {{(config('constants.upcoming_event_days'))}} days</small>
                    </div>
                </div>
                <div class="stat-card-table mt-auto new-content-stat-table ">
                    <table class="w-100">
                        <thead>
                            <tr>
                                <td><small>Title</small></td>
                                <td><small>Date</small></td>
                                <td><small>Duration</small></td>

                            </tr>
                        </thead>
                        <tbody class="">
                            @if(count($upcomingEvents)>0)
                            @foreach($upcomingEvents as $upcomingEvent)
                            <tr>
                                <td>
                                    <a class="text-dark text-decoration-none"
                                        href="{{ route('events.editForm', ['event' => $upcomingEvent->event_id]) }}">{{ $upcomingEvent->title }}</a>
                                </td>
                                <td>
                                    {{ date('d M Y', strtotime($upcomingEvent->start_date_time)) }} 
                                </td>
                                <td>
                                {{ date(config('constants.time_format'), strtotime($upcomingEvent->start_date_time)) }} - 
                        
                                {{ Helper::getEndtime($upcomingEvent->start_date_time, $upcomingEvent->duration) }}
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="2"> <span class="border rounded text-center py-2 d-block my-2"> !!No upcoming events in the next {{(config('constants.upcoming_event_days'))}} days!!</span></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $upcomingEvents->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>