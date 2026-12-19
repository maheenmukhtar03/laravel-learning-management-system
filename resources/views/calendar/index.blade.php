@extends('layouts.master')
@section('title', 'Calendar')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/fullcalendar/main.css') }}">
<div class="d-lg-flex justify-content-between d-block mb-4">
    <div class="col-lg-6">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Calendar</h4>
        </div>
    </div>
    <div class="filters-forms col-lg-6 ml-auto">
        <div class="add-records-btns d-flex justify-content-end">
           
                    @auth
                        @role(config('constants.roles.admin'))    
                            <button onclick="markHoliday(0)" type="button" class="btn bg-transparent mr-2 p-0"><i class="fa fa-plus"></i><span> Mark Holiday</span></button>
                            <button onclick="openFormModal('create_event')" type="button" class="btn bg-transparent mr-2 p-0"><i class="fa fa-plus"></i><span> Create Event </span></button>
                            <button onclick="exportCalendar()" type="button" class="btn bg-transparent p-0"><i class="fa fa-file-export"></i><span> Export </span></button>
                        @endrole
                    @endauth

                    <a href="{{ route('sync.outlook.calendar') }}" class="btn bg-transparent mr-2 p-0" ><i class="fa fa-calendar"></i> <span> Sync Calendar </span></a>

                    <input type="hidden" id="calendarMonth" /> 
                    <input type="hidden" id="calendarYear" /> 
                    
        </div>
    </div>  
    
</div>
<div class="bg-light p-4 rounded" style="overflow:auto;">
    <div id="calendar"></div>
</div>



<script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>

<script src="{{ asset('assets/js/fullcalendar/main.js') }}"></script>

<script>
    // Function to open the form in a modal
    function openFormModal(modalId) {
    var url = '{{ route('get-form', ':modalId') }}';
    url = url.replace(':modalId', modalId);
    $('#modal_content').html('');

    modalOpenAjax(url);
    }
    
    $(function() {
        var date = new Date()
        var d = date.getDate(),
            m = date.getMonth(),
            y = date.getFullYear()
        var $popover;
        var Calendar = FullCalendar.Calendar;
        var calendarEl = document.getElementById('calendar');
        var calendar = new Calendar(calendarEl, {

            eventContent: function(arg) 
            {
                return {
                    html: '<div class="event-title">' + arg.event.title + '</div>', //display only name
                };
            },
            timeZone: 'Asia/Karachi',
            headerToolbar: {
                left: 'today',
                center: 'prev,title,next',
                right: 'dayGridMonth,timeGridWeek'
            },
            customButtons: {
                prev: {
                    text: 'Prev',
                    click: function() {
                        calendar.prev();
                        loadEvents(calendar.getDate());
                    }
                },
                next: {
                    text: 'Next',
                    click: function() {
                        calendar.next();
                        loadEvents(calendar.getDate());
                    }
                },
            },

            themeSystem: 'bootstrap',

            events: [], // Initialize with an empty array
            eventClick: function(info) {
                var event = info.event;
                if(event.extendedProps.type== '{{config("constants.holiday")}}')
                {
                    var options = {
                        weekday: 'short',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                    };

                    var formattedStartDate = event.start.toLocaleString('en-US', options);
                    
                    var formattedEndDate = '';
                    if(event.end)
                    {
                        formattedEndDate = "<br/><b>To: </b>"+event.end.toLocaleString('en-US', options);
                    }
                    else
                    {
                        formattedEndDate = "<br/><b>To: </b>"+event.start.toLocaleString('en-US', options);
                    }
                    
                    
                    
                    var content = "<div class='content-card'>" +
                                        "<div class='event-title'><h6 class=''>" + event.extendedProps.headings + "</h6></div>" +
                                        "<p class='card-text'><b>From: </b>" + formattedStartDate + formattedEndDate + "</p>" +
                                        @auth
                                                @role(config('constants.roles.admin'))
                                                    "<div class='text-center'>" +
                                                    "<a href='javascript:void(0)' class='edit-holiday' id="+event.extendedProps.holidayId+"><i class='fas fa-pencil-alt text-dark'></i></a>&nbsp;&nbsp;&nbsp;" +
                                                    "<a href='' class='delete-holiday' id="+event.extendedProps.holidayId+"><i class='fa fa-trash-alt text-dark'></i></a>" +
                                                    "</div>" +
                                                @endrole
                                        @endauth
                                    "</div>";

                   
                }
                else
                {   
                    var content = "<div class='content-card'>" +
                        "<div class='event-title'><h6 class=''>" + event.extendedProps.headings + "</h6></div>" +
                        "<div class='event-session'><small class='font-weight-bold'>Session: <span class='font-weight-light'>" + event.extendedProps.session + "</span></small></div>" +
                        (event.extendedProps.day ? "<div class='event-day'><small class='font-weight-bold'>Day: <span class='font-weight-light'>" + event.extendedProps.day + "</span></small></div>" : "") +
                        "<div class='event-trainer'><small class='font-weight-bold'><i class='fa fa-user-tie mr-1'></i>Trainer: <span class='font-weight-light'>" + event.extendedProps.trainer + "</span></small></div>" +
                        "<div class='date-time-info'><small class='font-weight-bold'><i class='fa fa-clock mr-1'></i><span class='font-weight-light'>" + event.extendedProps.training_time + "</span></small></div>" +
                        "<div class='date-time-info'><small class='font-weight-bold'><i class='fas fa-map-marker-alt mr-1'></i><span class='font-weight-light'>" + event.extendedProps.location + "</span></small></div>" +
                        "<div class='event-goto-btn'><a href='" + event.extendedProps.link + "' class='btn btn-block rounded p-2 font-weight-bold'>Go to Training</a></div>" +
                        "</div>"; 
                }
   
                $(info.el).popover({
                    content: content,
                    placement: 'auto',
                    html: true,
                    trigger: 'manual'
                });
                // Initialize or update the popover
                if ($popover) {
                    $popover.popover('hide');
                }

                $(info.el).popover({
                    content: content,
                    placement: 'auto',
                    html: true,
                    trigger: 'manual',
                    template: '<div class="popover standard-popover" role="tooltip"><div class="arrow"></div><div class="popover-body"></div></div>'
                });

                $popover = $(info.el);
                $popover.popover('show');

                // Add a click event listener to the document to close the popover
                $(document).on('click', function(event) {
                    if (!$popover.is(event.target) && $popover.has(event.target).length ===0) {
                        $popover.popover('hide');
                        $popover = null;
                    }
                });

                // Prevent the click event from propagating to the document
                info.jsEvent.stopPropagation();
            },

        });

        calendar.render();



        //call method to loadevent
        loadEvents(date);

        //get events by dates
        function loadEvents(dateString) {

            var dateString = new Date(dateString);

            let month = dateString.getMonth() + 1;
            let year = dateString.getFullYear();

            $('#calendarMonth').val(month);
            $('#calendarYear').val(year);


            $(".loader").show();

            //ajax call for
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('calendar.events') }}",
                dataType: 'json',
                method: 'post',
                data: {
                    month: month,
                    year: year
                },
                success: function(result) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(result);

                    $(".loader").hide();
                },
                error: function(data, textStatus, errorThrown) {
                    $(".loader").hide();
                    console.log(JSON.stringify(data));
                }

            });
        }

        //today button clicked
    $( ".fc-today-button" ).on( "click", function( event ) {
        loadEvents(date);
    });




    });

    function exportCalendar()
    {
        $(".loader").show();
        let month = $('#calendarMonth').val();
        let year = $('#calendarYear').val();

        let url = "{{ route('export.calendar', ['month' => ':month', 'year' => ':year']) }}";
        url = url.replace(':month', month).replace(':year', year);
        
        window.location = url;
        $(".loader").hide();
    }

    function markHoliday(holidayId) 
    {
       
        var url = '';
        if(holidayId)
        {
            urlWithHardCodeParam = "{{route('mark.holiday.form',['holiday' => ':holidayId']) }}";
            url = urlWithHardCodeParam.replace(':holidayId', encodeURIComponent(holidayId));
        }
        else
        {
            url = "{{route('mark.holiday.form') }}";
        }
       
        $('#modal_content').html('');

        modalOpenAjax(url)
    }

    $(document).on('click', '.edit-holiday', function () {
        let holidayId = $(this).attr("id"); 
        markHoliday(holidayId);
    });

    $(document).on('click', '.delete-holiday', function () {
        let holidayId = $(this).attr("id"); 

        if (confirm('Are you sure you want to delete this holiday?')) 
        {
            $(".loader").show();
            toastr.options = 
                    {
                        "closeButton": true,   
                        "timeOut": "3000",     
                        "extendedTimeOut": "1000", 
                        "progressBar": true,   
                        "positionClass": "toast-top-right", 
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    };
            urlWithHardCodeParam = "{{route('delete.holiday',['id' => ':holidayId']) }}";
            url = urlWithHardCodeParam.replace(':holidayId', encodeURIComponent(holidayId));

            $.ajax({
                url: url,
                type: 'DELETE',
                success: function(response) {
                    if (response.status) 
                    {
                        toastr.success(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    } 
                    else {
                        toastr.error(response.message);
                        $(".loader").hide();
                    }
                },
                error: function(error) {
                    $(".loader").hide();
                    //alert('Error deleting holiday: ' + error.responseJSON.message);
                }
            });
        }
       
        
    });

</script>
@endsection
