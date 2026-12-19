@extends('layouts.master')
<!-- Add this in the <head> section of your HTML layout -->
@section('content')
<div class="col-lg-12">
        <div class="overview-wrap mb-5">
            <h4 class="font-weight-normal">{{ $event->title }}</h4>
        </div>
        <ul class="nav nav-tabs bg-greenish-white horizontal-tabs border-0" id="trainingTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link text-dark active" id="sessions-tab" data-toggle="tab" href="#sessions" role="tab"
                    aria-controls="sessions" aria-selected="true">Sessions</a>
            </li>
            <li class="nav-item">
                    <a class="nav-link text-dark" id="details-tab" data-toggle="tab" href="#details" role="tab"
                        aria-controls="details" aria-selected="false">Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" id="feedback-tab" data-toggle="tab" href="#feedback" role="tab"
                    aria-controls="feedback" aria-selected="false">Feedback</a>
            </li>
        </ul>
        <div class="tab-content tabmargin card-content" id="trainingTabsContent">
            <div class="tab-pane  fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                <div class="col-lg-12">
                    <div class="savedFiles">
                        @if($eventDocuments)
                            @foreach($eventDocuments as $eventDocument)
                                @if(!empty(Arr::get($eventDocument,'user_visible')))
                                    <div class="document-container">
                                        @if(Helper::isFileExtensionForIcon(Arr::get($eventDocument,'file')))
                                            <img class="imgicon" src="{{asset(config('constants.files.filetypes'))}}/{{Helper::isFileExtensionForIcon(Arr::get($eventDocument,'file'))}}" >
                                        @else
                                            <img class="imgicon" src="{{asset(config('constants.files.event_documents'))}}/thumbnail/{{Arr::get($eventDocument,'file')}}" >
                                        @endif
                                        <div class="button-container">
                                            <a class="downloadFile" data-filepath="{{asset(config('constants.files.event_documents'))}}/{{Arr::get($eventDocument,'file')}}"><i class="fa fa-download"></i></a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>     

                    <div class="alert alert-danger small"  id="img-error"   style="display:none"></div>
                    <div class="alert alert-success small" id="img-success" style="display:none"></div> 

                    <div class="overview-wrap">
                        <p> <span>Details:</span> <small>{!! $event->details !!}</small> </p>
                    </div>
                    
                </div>
            </div>
            <div class="tab-pane fade active show" id="sessions" role="tabpanel" aria-labelledby="sessions-tab">
                <div class="bg-light rounded">
                    <div class="selected-participants">
                        @foreach ($sessions as $session)
                                <div class="session-detail-card my-5 border shadow-sm rounded-sm">
                                    <div class="session-card-header p-3 d-lg-flex justify-content-between d-block">
                                            <div class="sch-content">
                                                <div class="session-title"><h5 class="mb-0">{{ Arr::get($session, 'name') }}</h5></div>
                                                <div class="session-trainer"><i class="fas fa-user-tie mr-1"></i> <small class="session-trainer-name" ><small>Trainer: {{ Arr::get($session, 'trainer') }}</small></small> </div>
                                                @if (empty(Arr::get($session, 'days_exist')))
                                                    <div class="session-trainer"><i class="fas fa-clock mr-1"></i>  <small class="session-time-value" ><small>{{ date(config('constants.date_time_format'), strtotime($session->start_date_time)) }}</small></small> </div>
                                                    <div class="session-location"><i class="fas fa-map-marker-alt mr-1"></i>  <small class="session-location-value" ><small>{{ $session->locations->name }}</small></small> </div>
                                                    
                                                @endif
                                            </div>
                                            <div class="sch-action-btns d-flex flex-wrap align-self-top my-4 my-lg-0">
                                                @if (empty(Arr::get($session, 'days_exist')))    
                                                    @if(!empty(Arr::get($session, 'zoom_join_url')))
                                                        <small class="add-seesion-day-btn cursor-pointer mr-2">
                                                        <i class="fa fa-video" aria-hidden="true"></i>
                                                            <small onclick="joinZoomMeeting('{{ $session->zoom_join_url}}')" class="">Zoom</small>
                                                        </small>
                                                    @endif
                                                @endif
                                            </div>
                                    </div>
                                    <div class="session-card-body  d-flex sessionClass" sessionId="{{ Arr::get($session, 'id') }}" sessionDays="{{count($session->eventSessionDays)}}">
                                        @foreach ($session->eventSessionDays as $eventSessionDay)
                                                <div class="day-detail-box d-block d-sm-block d-lg-flex d-md-flex  col-lg-4 col-md-12 col-sm-12 col-12 info-box-{{ Arr::get($session, 'id') }} ">
                                                    <div class="date-box text-center rounded-lg">
                                                        <h2 class="mb-0 ">{{ date('d', strtotime(Arr::get($eventSessionDay, 'start_date_time'))) }}</h2>
                                                        <p class="mb-0 ">{{ date('M', strtotime(Arr::get($eventSessionDay, 'start_date_time'))) }}</p>
                                                    </div>
                                                    <div class="day-desc my-4 text-center text-lg-left">
                                                        <div class="day-name">
                                                            <h6 class="mb-0 text-uppercase font-weight-bold">{{ Arr::get($eventSessionDay, 'name') }}</h6>
                                                            <small class="bg-light-gray rounded px-2 rounded-pill border-light d-none"> Ended</small>
                                                        </div>
                                                        <div class="slot-start-end-time d-flex align-items-center justify-content-center justify-content-lg-start">
                                                            <i class="far fa-clock mr-2"></i>
                                                            <small class>{{ date(config('constants.time_format'), strtotime(Arr::get($eventSessionDay, 'start_date_time'))) }}</small> 
                                                            <span>-</span>
                                                            <small>
                                                                {{ Helper::getEndtime(Arr::get($eventSessionDay, 'start_date_time'), Arr::get($eventSessionDay, 'duration')) }}
                                                            </small>
                                                        </div>

                                                        <div class="session-location d-flex align-items-center justify-content-center justify-content-lg-start">
                                                            <i class="fas fa-map-marker-alt mr-2"></i>
                                                            <small class>{{ Arr::get($eventSessionDay->locations,'name') }}</small>
                                                        </div> 
                                                    </div>
                                                    <div class="day-action-btns d-flex align-items-top ml-auto justify-content-center justify-content-lg-start">
                                                        @if(!empty(Arr::get($eventSessionDay, 'zoom_join_url')))
                                                            <i class="fas fa-video cursor-pointer" onclick="joinZoomMeeting('{{ Arr::get($eventSessionDay, 'zoom_join_url') }}')"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                        @endforeach
                                        
                                        <button id="prevBtn-session-{{ Arr::get($session, 'id') }}" class="days-navigation-btns backBtn bg-light-gray border-light shadow-sm" session="{{ Arr::get($session, 'id') }}">
                                            <i class="fas fa-arrow-left"></i> 
                                        </button>
                                        <button id="nextBtn-session-{{ Arr::get($session, 'id') }}" class="days-navigation-btns nextBtn bg-light-gray border-light shadow-sm" session="{{ Arr::get($session, 'id') }}">
                                            <i class="fas fa-arrow-right"></i>
                                        </button>
                                        
                                    </div>
                                </div>
                        @endforeach
                    </div>
        
                </div>
            </div>
            <div class="tab-pane  fade" id="feedback" role="tabpanel" aria-labelledby="feedback-tab">
                @if(!$hasSubmittedFeedback)
                    @include('events.feedbackForm')
                @else
                <div class="container-feedback">
                    <h5 style="text-align: center">You have submitted the feedback for this training.</h5>
                </div>
                @endif
            </div>
        </div>
</div>

   
       
    </div>
    

   

    <script>
    $(document).ready(function() {
    
    //Start--make default session id array    
    var currentSlide = [];

    // Select elements with the class "myClass"
    $('.sessionClass').each(function() {
        var attributeValue = $(this).attr('sessionId');
        var noOfDays = $(this).attr('sessiondays');
        const isMobile = window.matchMedia("only screen and (max-width: 768px)").matches;
        if (isMobile) {
                if(noOfDays >= 2)
                {
                    $(this).find(".days-navigation-btns").show();
                }else{
                    $(this).find(".days-navigation-btns").hide();
                }
        }else{
            if(noOfDays > 3){
                $(this).find(".days-navigation-btns").show();
            }else{
                    $(this).find(".days-navigation-btns").hide();
                }
        }
        currentSlide[attributeValue] = 0;
    });

    //end--make default session id array   



    $('.nextBtn').on('click', function() {
       sessionId = $(this).attr('session');
       
       if (currentSlide[sessionId] < $(".info-box-"+sessionId).length - 1) {
        currentSlide[sessionId]++;
            showSlide(currentSlide[sessionId],sessionId);
            //prevBtn.show(); // Show the "Back" button when sliding to the right
            $('#prevBtn-session-'+sessionId).show();
        }
    });

    $('.backBtn').on('click', function() {
        sessionId = $(this).attr('session');

        if (currentSlide[sessionId] > 0) {
            currentSlide[sessionId]--;
            showSlide(currentSlide[sessionId],sessionId);
        }
    });



    
    function showSlide(slideNumber,sessionId) {
        $(".info-box-"+sessionId).css('transform', `translateX(-${slideNumber * 100}%)`);
        
        // Hide/show arrow buttons based on current slide
        if (slideNumber === 0) {
            $('#prevBtn-session-'+sessionId).hide();
            $('#nextBtn-session-'+sessionId).show();
        } else if (slideNumber === $(".info-box-"+sessionId).length - 1) {
            $('#prevBtn-session-'+sessionId).show();
            $('#nextBtn-session-'+sessionId).hide();
        } else {
            $('#prevBtn-session-'+sessionId).show();
            $('#nextBtn-session-'+sessionId).show();
        }
    }

    // Initially hide the "Back" button
    $('.backBtn').hide();
});


$(document).on('click', '.downloadFile', function (e) {
            e.preventDefault();  //stop the browser from following
    
            var filepath = $(this).attr('data-filepath');
            window.open(filepath , '_blank');
        });

function joinZoomMeeting(url)
{
    window.open(url, '_blank');
}
    </script>



<script>
    // Function to store the selected tab in local storage
    function storeSelectedTab(tabId) {
        localStorage.setItem('selectedUserProfileTab', tabId);
    }
    
    // Function to retrieve and set the selected tab from local storage
    function setSelectedTab() {
        const selectedUserProfileTab = localStorage.getItem('selectedUserProfileTab');
        if (selectedUserProfileTab) {
            const tabLink = document.querySelector(`[data-toggle="tab"][href="#${selectedUserProfileTab}"]`);
            if (tabLink) {
                tabLink.click(); // Programmatically click the tab link to show the saved tab
            }
        } else {
            // If no tab is stored in local storage, default to the General tab
            const sessionsTabLink = document.querySelector(`[data-toggle="tab"][href="#sessions"]`);
            if (sessionsTabLink) {
                sessionsTabLink.click();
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