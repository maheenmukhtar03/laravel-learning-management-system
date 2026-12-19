@auth
<div class="d-flex adminSidebar">
    <div class="admin-tabs border-right border-gray">
        <nav class="a-tabs d-flex align-center flex-column nav nav-tabs border-0" id="nav-tab" role="tablist">
            @if(Auth::user()->can('dashboard'))
    
            <a href="{{ route('dashboard') }}" class=" d-block p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.dashboard_tab') )) active @endif"> <img
                    src="{{asset('assets/images/sidebar-home-icon.png')}}" alt=""></a>
            @endif
    
            @if(Auth::user()->can('events') || Auth::user()->can('calendar.show') || Auth::user()->can('scan.qr.code') )
    
            <a href="{{ route('calendar.show') }}" id="trainings-tab"  class=" d-block p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.training_tab') )) active @endif "> <img
                    src="{{asset('assets/images/sidebar-calendar-icon.png')}}" alt=""></a>
            @endif
    
            @if(Auth::user()->can('users.index') || Auth::user()->can('roles.index') ||
            Auth::user()->can('permissions.index') )
    
            <a href="{{ route('users.index') }}" id="users-tab"  class=" d-block p-3 nav-item nav-link tab-icon @if(array_key_exists(Request::segment(1),config('constants.route_segments.user_tab') )) active @endif"> <img
                    src="{{asset('assets/images/sidebar-users-icon.png')}}" alt=""></a>
            @endif

            @if(Auth::user()->can('form.builder'))
            <a href="{{ route('form.builder') }}" id="settings-tab"  class=" d-block p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.form_builder_tab') )) active @endif"> <img
                    src="{{asset('assets/images/sidebar-forms-icon.png')}}" alt=""></a>
            @endif

            @if(Auth::user()->can('goals.index'))
            <a href="{{ route('goals.index') }}" id="goals-tab"  class=" d-block p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.goals_tab') )) active @endif"> <img
                src="{{asset('assets/images/sidebar-goals-icon.png')}}" alt=""></a>
            @endif

    
            @if(Auth::user()->can('api.setting.form'))
                <a href="{{ route('api.setting.form') }}" id="settings-tab"  class=" d-block p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.setting_tab') )) active @endif"> <img
                    src="{{asset('assets/images/sidebar-settings-icon.png')}}" alt=""></a>
            @endif
           
          
            <a href="{{ route('logout.perform') }}" id="logout-btn"  class=" d-block p-3 nav-item nav-link tab-icon"><i class="fas fa-sign-out-alt text-dark fa-2x"></i></a>

        </nav>
    
    </div>
    <div class="admin-tab-content tab-content " id="nav-tabContent">
        @if(Auth::user()->can('events') || Auth::user()->can('calendar.show') || Auth::user()->can('scan.qr.code') )
        <div class="admin-tab-pane tab-pane my-3 mx-3 p-3 @if(in_array(Request::segment(1),config('constants.route_segments.training_tab') )) active @endif  " id="trainings" role="tabpanel" aria-labelledby="trainings-tab">
            <div class="admin-tab-pane-heading">
                <h6 class="mb-0">My Trainings</h6>
            </div>
            <div class="admin-tab-pane-inner-nav d-flex flex-column">
            @if(Auth::user()->can('calendar.show'))
                <div class="admin-inner-nav-item mt-3 mb-2">
                    <a href="{{ route('calendar.show') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.training_tab.calendar') ) active  d-block bg-light-gray rounded @endif "><small> Calendar</small></a>
                </div>
            @endif
    
            @if(Auth::user()->can('calendar.events'))
                <div class="admin-inner-nav-item mb-2">
                    <a href="{{ route('events') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.training_tab.events') ) active  d-block bg-light-gray rounded @endif "><small> Events</small></a>
                </div>
            @endif

            @if(Auth::user()->can('feedback.question'))
                <div class="admin-inner-nav-item mb-2">
                    <a href="{{ route('feedback.question') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.training_tab.feedback') ) active  d-block bg-light-gray rounded @endif "><small> Feedback Questions</small></a>
                </div>
            @endif 

            @if(Auth::user()->can('feedback.answer'))
                <div class="admin-inner-nav-item mb-2">
                    <a href="{{ route('feedback.answer') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.training_tab.answers') ) active  d-block bg-light-gray rounded @endif "><small> Feedback Answers</small></a>
                </div>
            @endif
                
            </div>
        </div>
        @endif
    
        @if(Auth::user()->can('users.index') || Auth::user()->can('roles.index') ||
                    Auth::user()->can('permissions.index') )
            <div class="admin-tab-pane tab-pane my-3 mx-3 p-3 @if(array_key_exists(Request::segment(1),config('constants.route_segments.user_tab') )) active @endif " id="users" role="tabpanel" aria-labelledby="users-tab">
                <div class="admin-tab-pane-heading">
                    <h6 class="mb-0">Users</h6>
                </div>
                <div class="admin-tab-pane-inner-nav d-flex flex-column">
    
                @if(Auth::user()->can('users.index'))
                    <div class="admin-inner-nav-item mt-3 mb-2">
                        <a href="{{ route('users.index') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.user_tab.users') ) active  d-block bg-light-gray rounded @endif"><small> Users</small></a>
                    </div>
                @endif
                
                @if(Auth::user()->can('roles.index'))
                    <div class="admin-inner-nav-item mb-2">
                        <a href="{{ route('roles.index') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.user_tab.roles') ) active  d-block bg-light-gray rounded @endif"><small> Roles</small></a>
                    </div>
                @endif
    
                @if(Auth::user()->can('permissions.index'))
                    <div class="admin-inner-nav-item mb-2">
                        <a href="{{ route('permissions.index') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.user_tab.permissions') ) active  d-block bg-light-gray rounded @endif"><small> Permissions</small></a>
                    </div>
                @endif
    
                </div>
            </div>
        @endif    
    
    
        @if(Auth::user()->can('api.setting.form'))
            <div class="admin-tab-pane tab-pane my-3 mx-3 p-3 @if(array_key_exists(Request::segment(1),config('constants.route_segments.setting_tab') )) active @endif " id="settings" role="tabpanel" aria-labelledby="settings-tab">
                <div class="admin-tab-pane-heading">
                    <h6 class="mb-0">Configurations</h6>
                </div>
                <div class="admin-tab-pane-inner-nav d-flex flex-column">
                
                @if(Auth::user()->can('api.setting.form'))
                    <div class="admin-inner-nav-item mt-3 mb-2">
                        <a href="{{ route('api.setting.form') }}" class="text-dark text-decoration-none py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.setting_tab.api-setting') ) active  d-block bg-light-gray rounded @endif"><small> Api Settings</small></a>
                    </div>
                @endif
                </div>
            </div>
        @endif  
    

        @if(Auth::user()->can('goals.index'))
            <div class="admin-tab-pane tab-pane my-3 mx-3 p-3 @if(array_key_exists(Request::segment(1),config('constants.route_segments.goals_tab') )) active @endif " id="users" role="tabpanel" aria-labelledby="goals-tab">
                <div class="admin-tab-pane-heading">
                    <h6 class="mb-0">Goals</h6>
                </div>
                <div class="admin-tab-pane-inner-nav d-flex flex-column">

                @if(Auth::user()->can('goals.index'))
                    <div class="admin-inner-nav-item mt-3 mb-2">
                        <a href="{{ route('goals.index') }}" class="text-dark text-decoration-none  py-0 px-2 @if(Request::segment(1)==config('constants.route_segments.goals_tab.goals') ) active  d-block bg-light-gray rounded @endif"><small> Goals</small></a>
                    </div>
                @endif
                </div>
            </div>
        @endif
    
    </div>
</div>

@endauth