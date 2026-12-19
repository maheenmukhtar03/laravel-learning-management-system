<div class="container-fluid bg-transparent ">
@auth      
    <a href="/" class="navbar-brand">
        <img src="/assets/images/acme-logo.png" alt="Acme Logo" class="brand-image">
    </a>
@endauth

@auth    
    @if (Auth::user()->hasRole(config('constants.roles.admin')))
    <ul class="navbar-nav adminSideBarCollapseBtn">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    @endif
         @if (!Auth::user()->hasRole(config('constants.roles.admin')))
            <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse order-3 justify-content-center" id="navbarCollapse">
                <ul class="navbar-nav justify-content-center gap-4">

                    @if(Auth::user()->can('dashboard'))
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link  text-dark active">Dashboard</a>
                    </li>
                    @endif

                    @if(Auth::user()->can('events') || Auth::user()->can('calendar.show') || Auth::user()->can('scan.qr.code') )

                    <li class="nav-item dropdown">
                        <a id="myTrainingsDD" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
                            class="nav-link text-dark dropdown-toggle">My Trainings <span
                                class="fa fa-angle-down ml-1"></span></a>

                        <ul aria-labelledby="myTrainingsDD" class="dropdown-menu border-0" style="left: 0px; right: inherit;">

                            @if(Auth::user()->can('calendar.show'))
                            <li class="nav-item"><a href="{{ route('calendar.show') }}"
                                    class="nav-link dropdown-item">Calendar</a></li>
                            @endif

                            @if(Auth::user()->can('scan.qr.code') && Auth::user()->can('attendance.save'))
                            <li class="nav-item d-block d-lg-none d-md-none d-sm-none"><a href="{{ route('scan.qr.code') }}" class="nav-link dropdown-item">Mark
                                    Attendance</a>
                            </li>
                            @endif

                            @if(Auth::user()->can('events'))
                            <li class="nav-item">
                                <a href="{{ route('events') }}" class="nav-link dropdown-item">Events</a>
                            </li>
                            @endif

                        </ul>
                    </li>
                    @endif

                    @if(!empty($hasAccess))
                        <li class="nav-item dropdown">
                            <a id="myGoalsDD" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
                                class="nav-link text-dark dropdown-toggle">Goals <span
                                    class="fa fa-angle-down ml-1"></span></a>

                            <ul aria-labelledby="myGoalsDD" class="dropdown-menu border-0" style="left: 0px; right: inherit;">
                                <li class="nav-item"><a href="{{ route('goals.index') }}"
                                        class="nav-link dropdown-item">Goal Objectives</a></li>
                            </ul>
                        </li>
                    @else
                        @if($midYearVisible === true || $finalYearVisible === true)
                            <li class="nav-item dropdown">
                                <a id="myGoalsDD" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
                                    class="nav-link text-dark dropdown-toggle">Reviews<span
                                        class="fa fa-angle-down ml-1"></span></a>

                                    <ul aria-labelledby="myGoalsDD" class="dropdown-menu border-0" style="left: 0px; right: inherit;">
                                        @if($midYearVisible === true)
                                            <li class="nav-item"><a href="{{ route('mid.year.review.create') }}"
                                                    class="nav-link dropdown-item">Mid Year Review</a></li>
                                        @endif
                                        @if($finalYearVisible === true)
                                            <li class="nav-item"><a href="{{ route('final.year.review.create') }}"
                                                class="nav-link dropdown-item">Final Year Review</a></li>
                                        @endif
                                    </ul>
                            </li>
                        @endif
                        {{-- @if($goalApprovalVisible === true)
                            <li class="nav-item">
                                <a href="{{ route('goal.approval.form') }}" class="nav-link  text-dark">Goal Approval</a>
                            </li>
                        @endif --}}
                    @endif
                    @if(Auth::user()->can('users.index') || Auth::user()->can('roles.index') ||
                    Auth::user()->can('permissions.index') )
                    <li class="nav-item dropdown">
                        <a id="myTrainingsDD" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
                            class="nav-link text-dark dropdown-toggle">Users <span class="fa fa-angle-down ml-1"></span></a>

                        <ul aria-labelledby="myTrainingsDD" class="dropdown-menu border-0 shadow"
                            style="left: 0px; right: inherit;">

                            @if(Auth::user()->can('users.index'))
                            <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link dropdown-item">Users</a>
                            </li>
                            @endif

                            @if(Auth::user()->can('roles.index'))
                            <li class="nav-item"><a href="{{ route('roles.index') }}" class="nav-link dropdown-item">Roles</a>
                            </li>
                            @endif

                            @if(Auth::user()->can('permissions.index'))
                            <li class="nav-item">
                                <a href="{{ route('permissions.index') }}" class="nav-link dropdown-item">Permissions</a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if(Auth::user()->can('api.setting.form'))
                    <li class="nav-item dropdown">
                        <a id="myTrainingsDD" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"
                            class="nav-link text-dark dropdown-toggle">Configuration <span
                                class="fa fa-angle-down ml-1"></span></a>
                        <ul aria-labelledby="myTrainingsDD" class="dropdown-menu border-0 shadow"
                            style="left: 0px; right: inherit;">
                            
                            @if(Auth::user()->can('api.setting.form'))
                            <li class="nav-item"><a href="{{ route('api.setting.form') }}" class="nav-link dropdown-item">API
                                    Setting</a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a href="{{ route('logout.perform') }}" class="nav-link  text-dark">Logout</a>
                    </li>
                </ul>


            </div>
        @endif

        <ul class="navbar-nav order-md-3">
            @if(!empty($hasAccess))
            <li class="nav-item dropdown">
                <a href="#" class="dropdown" data-toggle="dropdown" style="color: rgba(0, 0, 0, .5)">
                    <span class="mr-2">{{ ucfirst(session('selected_role') ?? 'Select Role') }}</span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <form method="GET">
                        @php
                            $allRoles = Helper::getEmployeeRoleTypes(Auth::user());
                            $selectedRole = session('selected_role') ?? request('role');
                        @endphp
                        @foreach($allRoles as $role)
                            <button type="submit" name="role" value="{{ $role }}" 
                                class="dropdown-item d-flex justify-content-between {{ $selectedRole == $role ? 'active' : '' }}">
                                <span>{{ ucfirst($role) }}</span>
                                @if($selectedRole == $role)
                                    <i class="fas fa-check"></i>
                                @endif
                            </button>
                        @endforeach
                    </form>
                </div>
            </li>
            @endif
            </ul>

    <ul class="order-1 order-md-4 navbar-nav navbar-no-expand ml-auto top-menu-icons">
        <li class="nav-item">
            <div class="nav-link"> {{ Auth::user()->name }} </div>
        </li>
        <li class="nav-item ">
            <a class="nav-link profileDiv" href="{{ route('profile.index') }}">
                    @if (!empty(Auth::user()->image) && file_exists(public_path().config('constants.files.profile').Auth::user()->image))
                    <img src="{{ asset(config('constants.files.profile')) }}/{{ Auth::user()->image }}">
                    @else
                    <img src="{{ asset('assets/images/user-icon.png') }}" >
                    @endif
            </a>
        </li>
    </ul>
    @endauth
</div>
