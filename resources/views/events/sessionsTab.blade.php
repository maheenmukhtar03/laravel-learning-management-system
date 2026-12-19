<div class="row">
    <div class="col-md-12">
        <!--saad code here  -->
        <div class="bg-light p-4 rounded d-nonx">
            <button onclick="sessionAddForm({{ Arr::get($event, 'id') }})" type="button"
                class="bg-transparent float-right btn"><span><i
                    class="fa fa-plus"></i> Add Another Sesssion </span></button>
            <div class="alert alert-danger" id="msg-error" style="display:none"></div>
            <div class="alert alert-success" id="msg-success" style="display:none"></div>
            <div class="selected-participants" >
                @foreach ($sessions as $session)
                    <div class="session-detail-card my-5 border shadow-sm rounded-sm">
                        <div class="session-card-header p-3 d-lg-flex justify-content-between d-block">
                            <div class="sch-content">
                                <div class="session-title"><h5 class="mb-0">{{ Arr::get($session, 'name') }}</h5></div>
                                <div class="session-trainer"><i class="fas fa-user-tie mr-1"></i> <small class="session-trainer-name" ><small>Trainer: {{ Arr::get($session, 'trainer') }}</small></small> </div>
                                @if (empty(Arr::get($session, 'days_exist')))
                                    <div class="session-trainer"><i class="fas fa-clock mr-1"></i>  <small class="session-time-value" >
                                        <small class> {{ date('d M Y', strtotime($session->start_date_time)) }} </small> 
                                        <span></span> 
                                        <small class>{{ date(config('constants.time_format'), strtotime(Arr::get($session, 'start_date_time'))) }}</small> 
                                        <span>-</span> 
                                        <small>
                                        {{ Helper::getEndtime(Arr::get($session, 'start_date_time'), Arr::get($session, 'duration')) }}</small></small></div>
                                    <div class="session-location"><i class="fas fa-map-marker-alt mr-1"></i>  <small class="session-location-value" ><small>{{ Arr::get($session->locations,'name') }}</small></small> </div>
                                @endif
                            </div>
                            <div class="sch-action-btns d-flex flex-wrap align-self-top my-4 my-lg-0">
                                @if (empty(Arr::get($session, 'days_exist')))    
                                    @if(!empty(Arr::get($session, 'zoom_join_url')))
                                        <small class="add-seesion-day-btn cursor-pointer mr-2">
                                        <i class="fa fa-video" aria-hidden="true"></i>
                                            <small onclick="joinZoomMeeting('{{ Arr::get($session, 'zoom_join_url') }}')"  class="">Zoom</small>
                                        </small>
                                    @endif
                                @endif
                                <small class="add-seesion-day-btn cursor-pointer mr-2">
                                    <i class="far fa-calendar-plus"></i>
                                    <small onclick="addDaysForm({{ Arr::get($session, 'id') }})"  class="">Add day</small>
                                </small>

                                <small class="edit-seesion-btn cursor-pointer mr-2">
                                    <i class="fas fa-pencil-alt"></i>
                                    <small class="" onclick="sessionUpdateForm({{ Arr::get($session, 'id') }})">Edit Session</small>
                                </small>
                                
                                @if (empty(Arr::get($session, 'days_exist')))
                                <small class="add-seesion-attendance-btn cursor-pointer mr-2">
                                    <i class="fas fa-qrcode"></i>
                                    <small class="" onclick="scanQrCode({{ Arr::get($session, 'id') }})">Mark attendance</small>
                                </small>
                                @endif

                                @if ($session_count > 1)
                                <small class="add-seesion-day-btn cursor-pointer mr-2">
                                    <form class="delete-session-form" data-session-id="{{ Arr::get($session, 'id') }}"
                                    action="{{ route('session.destroy', ['event' => Arr::get($session, 'event_id'), 'session' => Arr::get($session, 'id')]) }}"
                                    method="POST">
                                    @csrf
                                            <i class="fas fa-trash-alt"></i>
                                            <small type="button" class="delete-session-btn ">Delete session</small>
                                        </form>
                                </small>
                                @endif
                            
                            </div>
                        </div>
                        <div class="session-card-body  d-flex sessionClass" sessionId="{{ Arr::get($session, 'id') }}" sessionDays="{{count($session->eventSessionDays)}}">
                            @foreach ($session->eventSessionDays as $eventSessionDay )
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
                                            <small class>{{ Arr::get($eventSessionDay->locations, 'name') }}</small>
                                        </div>
                                        
                                    </div>
                                    <div class="day-action-btns d-flex align-items-top ml-auto justify-content-center justify-content-lg-start">
                                        @if(!empty(Arr::get($eventSessionDay, 'zoom_join_url')))
                                         <i class="fas fa-video cursor-pointer" onclick="joinZoomMeeting('{{ Arr::get($eventSessionDay, 'zoom_join_url') }}')"></i>
                                        @endif
                                        <i class="fas fa-pencil-alt cursor-pointer" onclick="editDayForm('{{ route('session.editDaysForm',['eventSessionId'=>Arr::get($session, 'id'), 'eventSessionDayId' => Arr::get($eventSessionDay, 'id')] ) }}')"></i>
                                        <i class="fas fa-qrcode cursor-pointer" onclick="scanDayQrCode({{ Arr::get($eventSessionDay, 'id') }})"></i>
                                        <form class="delete-day-form btn-group"
                                            data-sessionDay-id="{{ Arr::get($eventSessionDay, 'id') }}"
                                            action="{{ route('session.destroyDay', ['eventSessionDayId' => Arr::get($eventSessionDay, 'id')]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                        <i class="fas fa-trash-alt delete-day-btn cursor-pointer"></i>
                                        </form>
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
</div>
<div class="d-flex justify-content-center">
    {{ $sessions->links() }}
</div>
<script>
    function sessionAddForm(eventId) {
        var url = '{{ route('session.form', ':eventId') }}';
        url = url.replace(':eventId', eventId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }


    function sessionUpdateForm(sessionId) {
        var url = '{{ route('session.updateForm', ':sessionId') }}';
        url = url.replace(':sessionId', sessionId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    $(document).ready(function() {
        // Listen for the click event on delete buttons
        $('.delete-session-btn').on('click', function() {
            var form = $(this).closest('.delete-session-form');
            var sessionId = form.data('session-id');
            var eventId = form.data('event-id');

            // Ask for confirmation
            var confirmDelete = confirm('Are you sure you want to delete this session?');

            if (confirmDelete) {
                // Send an AJAX request
                $(".loader").show();
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        // Remove the row from the table
                        form.closest('tr').remove();
                        if (result.status) {
                            $('#msg-error').show();
                            $("#msgerror").html(result.message);
                            setTimeout(() => {
                                $('#msg-error').hide();
                                $("#msg-error").html('');
                                window.location.reload();
                            }, 1000);
                        } else {
                            $('#msg-success').show();
                            $("#msg-success").html(result.message);
                            setTimeout(() => {
                                $('#msg-success').hide();
                                $("#msg-success").html(result.message);
                                window.location.reload();
                            }, 1000);
                        }
                    },
                    error: function(error) {
                        console.error('Error deleting session:', error);
                        $(".loader").hide();
                    }
                });
            }
        });
    });

    $(document).ready(function() {
        // Listen for the click event on delete day buttons
        $('.delete-day-btn').on('click', function() {
            var form = $(this).closest('.delete-day-form');

            // Ask for confirmation
            var confirmDelete = confirm('Are you sure you want to delete this day?');

            if (confirmDelete) {
                // Send an AJAX request
                $(".loader").show();
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST', // Use POST to handle the _method: 'DELETE' in Laravel
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr(
                        'content'), // Use the CSRF token
                    },
                    success: function(result) {
                        // Handle success
                        if (result.status) {
                            $('#msg-error').show();
                            $("#msgerror").html(result.message);
                            setTimeout(() => {
                                $('#msg-error').hide();
                                $("#msg-error").html('');
                                window.location.reload();
                            }, 1000);
                        } else {
                            $('#msg-success').show();
                            $("#msg-success").html(result.message);
                            
                            setTimeout(() => {
                                $('#msg-success').hide();
                                $("#msg-success").html(result.message);
                                window.location.reload();
                            }, 1000);
                        }

                        // // Remove the row or element representing the deleted day
                        // form.closest('.day-container').remove();

                        // // Reload the page after a delay (you can customize this)
                        // setTimeout(function() {
                        //     $('#msg-error, #msg-success').hide();
                        //     $(".loader").hide();
                        //     window.location.reload();
                        // }, 1000);
                    },
                    error: function(error) {
                        console.error('Error deleting day:', error);
                        $(".loader").hide();
                    },
                });
            }
        });
    });

    function scanQrCode(eventSessionId) {
        var url = '{{ route('view.qrcode', ':eventSessionId') }}';
        url = url.replace(':eventSessionId', eventSessionId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    function scanDayQrCode(eventSessionDayId) {
        var url = '{{ route('view.dayqrcode', ':eventSessionDayId') }}';
        url = url.replace(':eventSessionDayId', eventSessionDayId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    function addDaysForm(eventSessionId) {
        var url = '{{ route('session.addDaysForm', ':eventSessionId') }}';
        url = url.replace(':eventSessionId', eventSessionId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    function viewDays(eventSessionId) {
        var url = '{{ route('view.sessionDays', ':eventSessionId') }}';
        url = url.replace(':eventSessionId', eventSessionId);
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    function editDayForm(url) {
        
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    function joinZoomMeeting(url)
    {
        window.open(url, '_blank');
    }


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

    // prevBtn.on('click', function() {
    //     if (currentSlide > 0) {
    //         currentSlide--;
    //         showSlide(currentSlide);
    //     }
    // });

    // nextBtn.on('click', function() {
    //     if (currentSlide < infoBoxes.length - 1) {
    //         currentSlide++;
    //         showSlide(currentSlide);
    //         prevBtn.show(); // Show the "Back" button when sliding to the right
    //     }
    // });

    // Initially hide the "Back" button
    $('.backBtn').hide();
});
</script>
