@extends('layouts.master')

@section('title', 'Profile Settings')

@section('content')

<!-- saad code -->
<div class="container">
    <div class="row">

        <div class="temp-banner flex-fill">
            <div class="cover-img">
            </div>
            <div class="mobile-center">
                <div id="timelineProfilePic" class='profileDiv'>
                    @if (!empty(Auth::user()->image) && file_exists(
                    public_path().config('constants.files.profile').Auth::user()->image))
                    <img src="{{ asset(config('constants.files.profile')) }}/{{ Auth::user()->image }}"
                        class="center">
                    @else
                    <img src="{{ asset('assets/images/user-icon.png') }}" class="center">
                    @endif

                </div>
                <div id="removeProfileImageDiv">
                    @if (!empty(Auth::user()->image))
                    <a href="#_" class="profile-image-remove" title="Remove" id="profile-image-remove"></a>
                    @endif
                </div>
                <form id="profileImageForm" method="post" enctype="multipart/form-data"
                    action="{{ route('profile.image.upload') }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <div class="profile-upload">
                        <input type="file" name="profile_image" id="profile_image" class="custom-file-input"
                            original-title="Change profile Picture">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="row my-5 align-items-center">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="name-seciton">
                <div class="person-name">
                    <h1 class="mb-0">{{ Auth::user()->name }}</h1>
                    @foreach ($user->roles as $role)
                    <span class="administrator mr-2"> {{ $role->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="d-flex profile-stats">
                <div class="stat-item-one">
                    <h2 class="count stat-count font-size-lg d-block">0</h2>
                    <small class="stat-label">Points Awarded</small>
                </div>
                <div class="stat-item-two">
                    <h2 class="count stat-count font-size-lg d-block">0</h2>
                    <small class="stat-label">Badges Received</small>
                </div>
                <div class="stat-item-three">
                    <h2 class="count stat-count font-size-lg d-block">0</h2>
                    <small class="stat-label">Certificates Received</small>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-tabs-section">
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-item nav-link text-dark active" id="summary-tab" data-toggle="tab"
                    href="#summary">Summary</a>
                <!-- <a class="nav-item nav-link text-dark" id="leaderboard-tab" data-toggle="tab" href="#leaderboard">Leader
                    Board</a> -->
                <!-- <a class="nav-item nav-link text-dark" id="points-tab" data-toggle="tab" href="#points">Points</a> -->
                <!-- <a class="nav-item nav-link text-dark" id="badges-tab" data-toggle="tab" href="#badges">Badges</a> -->
                <!-- <a class="nav-item nav-link text-dark" id="certificates-tab" data-toggle="tab"
                    href="#certificates">Certificates</a> -->
                <a class="nav-item nav-link text-dark" id="setting-tab" data-toggle="tab" href="#setting">Setting</a>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="summary" role="tabpanel" aria-labelledby="summary-tab">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-inner-content my-4">
                            <div class="tab-inner-title my-4">
                                <h6>My Trainings Count: <span class="rank-no"> {{ $participantEventCount }}</span>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 d-flex flex-column">
                    <div class="card bg-light-gray shadow-none br-10 border-0 stat-card flex-fill ">
                        <div class="card-body  stat-card-body d-flex flex-column">
                            <div class="d-flex stat-card-inner-header mb-4">
                                <div class="stat-card-title">
                                    <h5 class="mb-0">You are enrolled in the following trainings:</h5>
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
                                        @if(!empty($participantEvents))
                                            @foreach($participantEvents as $participantEvent)
                                            <tr>
                                                <td>
                                                    <a class="text-dark text-decoration-none" href="{{ route('events.detail', ['event' => $participantEvent->event_id]) }}">{{ $participantEvent->title }}</a>
                                                </td>
                                                <td>
                                                    {{ date('d M Y', strtotime($participantEvent->start_date_time)) }}                                                </td>
                                                <td>
                                                    {{ date(config('constants.time_format'), strtotime($participantEvent->start_date_time)) }} - 
                                            
                                                    {{ Helper::getEndtime($participantEvent->start_date_time, $participantEvent->duration) }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="2"> <span class="border rounded text-center py-2 d-block my-2"> !! You are not enrolled in any events !!</span></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                {{-- <div class="d-flex justify-content-center">
                                    {{ $upcomingEvents->links() }}
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="leaderboard" role="tabpanel" aria-labelledby="leaderboard-tab">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-inner-content my-4">
                            <div class="tab-inner-title my-4">
                                <h6>Rank : <span class="rank-no">0</span></h6>
                            </div>
                            <div class="content-section leaderboard-info">
                                <div class="table rank-table ">
                                    <table class="w-100">
                                        <thead>
                                            <tr>
                                                <th class="font-weight-normal">User</th>
                                                <th class="font-weight-normal">Points</th>
                                                <th class="font-weight-normal">Badges</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background-color:#e5e8e6;">
                                                <td>
                                                    <div class="d-flex align-items-center"> <span class="no">0.</span>
                                                        <span class="u-name profileDiv"> 
                                                            @if (!empty(Auth::user()->image) && file_exists(public_path().config('constants.files.profile').Auth::user()->image))
                                                                <img src="{{ asset(config('constants.files.profile')) }}/{{ Auth::user()->image }}"
                                                                class="center">
                                                            @else
                                                            <img src="{{ asset('assets/images/user-icon.png') }}" class="center">
                                                            @endif
                                                            {{ Auth::user()->name }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="crown-icon"><img src="assets/images/crown-icon.png"
                                                                alt=""></span>
                                                        <h3 class="points mb-0">0</h3>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge-icon"><img src="assets/images/badge-icon.png"
                                                                alt=""></span>
                                                        <h3 class="badges mb-0">0</h3>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="points" role="tabpanel" aria-labelledby="points-tab">

                <div class="row">
                    <div class="col-lg-4">
                        <div class="tab-inner-title my-4">
                            <h6>General Info:</h6>
                        </div>
                        <div class="tab-inner-content">
                            <div class="general-info content-section">
                                <div class="d-flex justify-content-between">
                                    <span>Login:</span> <span>user@example.com</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Email:</span> <span>user@example.com</span>
                                </div>
                            </div>
                        </div>

                        <div class="tab-inner-title my-4">
                            <h6>Change Password</h6>
                        </div>

                        <div class="change-password-tab content-section my-4">
                            <div class="change-password">
                                <form action="{{ route('change.password.perform') }}" method="POST"
                                    class="change-password-form">
                                    @csrf
                                    <div class="form-group mb-2 d-flex justify-content-between">
                                        <small for="current_password" class="">Current Password</small>
                                        <div class="input-field">
                                            <input type="password" type="password" autocomplete="off"
                                                class="form-control form-control-sm" id="current_password"
                                                name="current_password" maxlength="20"
                                                value="{{old('current_password')}}">
                                            <small>Type in your Current Password</small>
                                            @if($errors->has('current_password'))
                                            <small
                                                class="d-block mt-2 text-danger">{{ $errors->first('current_password') }}</small>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group mb-2 d-flex justify-content-between">
                                        <small for="new_password" class="">New Password</small>
                                        <div class="input-field">
                                            <input type="password" autocomplete="off"
                                                class="form-control form-control-sm" id="new_password"
                                                name="new_password" maxlength="20" value="{{old('new_password')}}">
                                            @if($errors->has('new_password'))
                                            <small
                                                class="d-block mt-2 text-danger">{{ $errors->first('new_password') }}</small>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group mb-2 d-flex justify-content-between">
                                        <small for="confirmnewpassword" class="">Confirm New Password</small>
                                        <div class="input-field">
                                            <input type="password" autocomplete="off"
                                                class="form-control form-control-sm" id="new_confirm_password"
                                                name="new_confirm_password" maxlength="20"
                                                value="{{old('new_confirm_password')}}">
                                            @if($errors->has('new_confirm_password'))
                                            <small
                                                class="d-block mt-2 text-danger">{{ $errors->first('new_confirm_password') }}</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <a href="{{ route('calendar.show') }}" class="btn mb-2 py-1 px-3"
                                            style="margin-right: 10px;">Cancel</a>
                                        <button type="submit" class="btn mb-2 py-1 px-3 submit-btn">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="tab-inner-title my-4">
                            <h6>Account Setting</h6>
                        </div>
                        <div class="content-section account-setting">
                            <form class="account-setting-form">
                                <div class="form-group mb-2 d-flex justify-content-between">
                                    <small for="language" class="">Language</small>
                                    <div class="input-field">
                                        <input type="text" class="form-control form-control-sm" id="language">
                                    </div>
                                </div>

                                <div class="form-group mb-2 d-flex justify-content-between">
                                    <small for="timezone" class="">Time Zone</small>
                                    <div class="input-field">
                                        <input type="text" class="form-control form-control-sm" id="timezone">
                                        <small>Select your time zone to see dates in the user portal in your
                                            local time</small>
                                        <small>The admin portal time zone is set by the account admin</small>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn mb-2 py-1 px-3 submit-btn">Save</button>
                                </div>
                            </form>
                        </div>


                    </div>
                </div>

            </div>
            <div class="tab-pane fade" id="badges" role="tabpanel" aria-labelledby="badges-tab">Badges</div>
            <div class="tab-pane fade" id="certificates" role="tabpanel" aria-labelledby="certificates-tab">
                Certificates
            </div>
            <div class="tab-pane fade" id="setting" role="tabpanel" aria-labelledby="setting-tab">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-inner-content my-4">
                            <div class="tab-inner-title my-4">
                                <h6>Change Password</h6>
                            </div>

                            <div class="change-password-tab content-section my-4">
                                <div class="change-password col-lg-4">
                                    <form action="{{ route('change.password.perform') }}" method="POST"
                                        class="change-password-form">
                                        @csrf
                                        <div class="form-group mb-2 row">
                                            <small class="col-lg-4" for="current_password">Current Password</small>
                                            <div class="input-field col-lg-8">
                                                <input type="password" type="password" autocomplete="off"
                                                    class="form-control form-control-sm" id="current_password"
                                                    name="current_password" maxlength="20"
                                                    value="{{old('current_password')}}">
                                                <small>Type in your Current Password</small>
                                                @if($errors->has('current_password'))
                                                <small
                                                    class="d-block  mt-2 text-danger">{{ $errors->first('current_password') }}</small>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group mb-2 row">
                                            <small class="col-lg-4" for="new_password">New Password</small>
                                            <div class="input-field col-lg-8">
                                                <input type="password" autocomplete="off"
                                                    class="form-control form-control-sm" id="new_password"
                                                    name="new_password" maxlength="20" value="{{old('new_password')}}">
                                                @if($errors->has('new_password'))
                                                <small
                                                    class="d-block  mt-2 text-danger">{{ $errors->first('new_password') }}</small>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group mb-2 row">
                                            <small class="col-lg-4" for="confirmnewpassword">Confirm New Password</small>
                                            <div class="input-field col-lg-8">
                                                <input type="password" autocomplete="off"
                                                    class="form-control form-control-sm" id="new_confirm_password"
                                                    name="new_confirm_password" maxlength="20"
                                                    value="{{old('new_confirm_password')}}">
                                                @if($errors->has('new_confirm_password'))
                                                <small
                                                    class="d-block  mt-2 text-danger">{{ $errors->first('new_confirm_password') }}</small>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <a href="{{ route('calendar.show') }}" class="btn mb-2 py-1 px-3"
                                                style="margin-right: 10px;">Cancel</a>
                                            <button type="submit" class="btn mb-2 py-1 px-3 submit-btn">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="tab-inner-title my-4 d-none">
                                <h6>My Rank : <span class="rank-no">0</span></h6>
                            </div>

                            <div class="content-section rank-info d-none">
                                <div class="table rank-table ">
                                    <table class="w-100">
                                        <thead>
                                            <tr>
                                                <th class="font-weight-normal">User</th>
                                                <th class="font-weight-normal">Points</th>
                                                <th class="font-weight-normal">Badges</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background-color:#e5e8e6;">
                                                <td>
                                                    <div class="d-flex align-items-center"> <span class="no">0.</span>
                                                        <span class="u-name"> <img src="assets/images/user-icon.png"
                                                                alt="" srcset="">
                                                                {{ Auth::user()->name }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="crown-icon"><img src="assets/images/crown-icon.png"
                                                                alt=""></span>
                                                        <h3 class="points mb-0">0</h3>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge-icon"><img src="assets/images/badge-icon.png"
                                                                alt=""></span>
                                                        <h3 class="badges mb-0">0</h3>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <div class="tab-inner-title my-5 d-none">
                                <h6 class="border-bottom pb-3">My Badges</h6>
                            </div>

                            <div class="content-section d-none">
                                <p class="my-4 text-center">No Badges Received</p>
                            </div>


                            <div class="tab-inner-title my-5 d-none">
                                <h6 class="border-bottom pb-3">My Certificates</h6>
                            </div>

                            <div class="content-section d-none">
                                <p class="my-4 text-center">No Certificates Received</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="chatbox chatbox22 chatbox--tray d-none">
    <div class="chatbox__title">
        <h6 class="mb-0"><a href="javascript:void(0)">Chat with us,we are Online! </a></h6>
        <div class="chat-header-icon">
        </div>
    </div>
    <div class="chatbox__body">

        <div class="chatbox__body__message chatbox__body__message--left">
            <img src="https://www.gstatic.com/webp/gallery/2.jpg" alt="Picture">
            <div class="clearfix"></div>
            <div class="ul_section_full">
                <ul class="ul_msg">
                    <li><strong>Person Name</strong></li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="chatbox__body__message chatbox__body__message--right">
            <img src="https://www.gstatic.com/webp/gallery/2.jpg" alt="Picture">
            <div class="clearfix"></div>
            <div class="ul_section_full">
                <ul class="ul_msg">
                    <li><strong>Person Name</strong></li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="chatbox__body__message chatbox__body__message--left">
            <img src="https://www.gstatic.com/webp/gallery/2.jpg" alt="Picture">
            <div class="clearfix"></div>
            <div class="ul_section_full">
                <ul class="ul_msg">
                    <li><strong>Person Name</strong></li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="chatbox__body__message chatbox__body__message--right">
            <img src="https://www.gstatic.com/webp/gallery/2.jpg" alt="Picture">
            <div class="clearfix"></div>
            <div class="ul_section_full">
                <ul class="ul_msg">
                    <li><strong>Person Name</strong></li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="chatbox__body__message chatbox__body__message--left">
            <img src="https://www.gstatic.com/webp/gallery/2.jpg" alt="Picture">
            <div class="clearfix"></div>
            <div class="ul_section_full">
                <ul class="ul_msg">
                    <li><strong>Person Name</strong></li>
                    <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>

    <div class="panel-footer">
        <div class="input-group d-flex align-items-center">
            <input id="btn-input" type="text" class="form-control input-sm chat_set_height border"
                placeholder="Type your message here..." tabindex="0" dir="ltr" spellcheck="false" autocomplete="off"
                autocorrect="off" autocapitalize="off" contenteditable="true" />

            <span class="input-group-btn border-right border-left-0 border-top-0 border-bottom-0">
                <button class="btn bt_bg btn-sm" id="btn-chat">
                    Send</button>
            </span>
        </div>
    </div>
</div>

<!-- saad code -->
<script>
//Profile image from
$('#profileImageForm').on('submit', (function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $('#img-error').hide();
    $('#img-error').html('');
    $(".loader").addClass("show");
    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            $(".loader").removeClass("show");
            if (data.errors) {
                jQuery.each(data.errors, function(key, value) {
                    $('#img-error').show();
                    $('#img-error').append('<li>' + value + '</li>');
                    setTimeout(() => {
                        $('#img-error').hide();
                    }, 4000);
                });
            } else {
                //$(".profileDiv").html(data);
                $('.profileDiv img').attr('src', data);
                $("#removeProfileImageDiv").html(
                    '<a href="#_" class="profile-image-remove"  id="profile-image-remove"></a>'
                );
            }

        },
        error: function(data) {
            $('#img-error').show();
            $('#img-error').html(
                'Unable to process request. Please refresh the page and try again!!'
            );

        }
    });
}));

$("#profile_image").on("change", function() {
    $("#profileImageForm").submit();
});

//// remove profile image
$("body").on('click', '#profile-image-remove', function() {
    var userselection = confirm("Do you wish to remove your Profile image permanently?");

    if (userselection == true) {
        var url = "{{ route('profile.image.remove') }}";
        removeImage(url);
    } else {
        return false;
    }

});

//Remove Image
function removeImage(url) {
    $(".loader").addClass("show");
    $.ajax({
        type: 'POST',
        url: url,
        cache: false,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            $(".loader").removeClass("show");
            if (data.errors) {
                $('#img-error').show();
                $('#img-error').html(data.errors);
                setTimeout(() => {
                    $('#img-error').hide();
                }, 4000);
            } else {
                location.reload();
            }

        },
        error: function(data) {
            $('#img-error').show();
            $('#img-error').html(
                'Unable to process request. Please refresh the page and try again!!');

        }
    });
};
</script>

<script>
// Function to store the selected tab in local storage
function storeSelectedTab(tabId) {
    localStorage.setItem('selectedProfileTab', tabId);
}

// Function to retrieve and set the selected tab from local storage
function setSelectedTab() {
    const selectedProfileTab = localStorage.getItem('selectedProfileTab');
    if (selectedProfileTab) {
        const tabLink = document.querySelector(`[data-toggle="tab"][href="#${selectedProfileTab}"]`);
        if (tabLink) {
            tabLink.click(); // Programmatically click the tab link to show the saved tab
        }
    } else {
        // If no tab is stored in local storage, default to the General tab
        const summaryTabLink = document.querySelector(`[data-toggle="tab"][href="#summary"]`);
        if (summaryTabLink) {
            summaryTabLink.click();
        }
    }
}

// Add an event listener to capture tab changes and store the selected tab
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('[data-toggle="tab"]');
    tabLinks.forEach(function(tabLink) {
        tabLink.addEventListener('click', function() {
            storeSelectedTab(tabLink.getAttribute('href').substring(1));
        });
    });

    // Set the selected tab when the page loads
    setSelectedTab();
});

$(document).ready(function() {
    setSelectedTab();
});
</script>

@endsection