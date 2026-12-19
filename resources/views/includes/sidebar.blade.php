@auth
   <!-- Brand Logo -->
    <div class="brand-link logo-switch">
        @if(Auth::user()->can('calendar.show')) 
            <a href="{{ route('calendar.show') }}" class="navbar-brand">
                <img src="{{ asset('assets/images/job-page-logo.png') }}" class="brand-image-xl logo-xs">
                <img src="{{ asset('assets/images/acme-logo.png') }}" alt="Acme" style="opacity: .8" class="brand-image-xs logo-xl">
            </a>
        @endif
    </div>
    <div class="admin-tabs  vh-100 border-right border-gray">
                <nav class="a-tabs" id="nav-tab" role="tablist">
                    @if(Auth::user()->can('dashboard'))
            
                    <a href="{{ route('dashboard') }}" class="p-3 nav-item nav-link tab-icon"> <img
                            src="{{asset('assets/images/sidebar-home-icon.png')}}" alt=""></a>
                    @endif
            
                    @if(Auth::user()->can('events') || Auth::user()->can('calendar.show') || Auth::user()->can('scan.qr.code') )
            
                    <a href="{{ route('calendar.show') }}" id="trainings-tab"  class="p-3 nav-item nav-link tab-icon @if(in_array(Request::segment(1),config('constants.route_segments.training_tab') )) active @endif "> <img
                            src="{{asset('assets/images/sidebar-calendar-icon.png')}}" alt=""></a>
                    @endif
            
                    @if(Auth::user()->can('users.index') || Auth::user()->can('roles.index') ||
                    Auth::user()->can('permissions.index') )
            
                    <a href="{{ route('users.index') }}" id="users-tab"  class="p-3 nav-item nav-link tab-icon @if(array_key_exists(Request::segment(1),config('constants.route_segments.user_tab') )) active @endif"> <img
                            src="{{asset('assets/images/sidebar-users-icon.png')}}" alt=""></a>
                    @endif
            
                    @if(Auth::user()->can('api.setting.form'))
                        <a href="{{ route('api.setting.form') }}" id="settings-tab"  class="p-3 nav-item nav-link tab-icon"> <img
                            src="{{asset('assets/images/sidebar-settings-icon.png')}}" alt=""></a>
                    @endif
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
            
            
        </div>
    <!-- Sidebar -->

@endauth