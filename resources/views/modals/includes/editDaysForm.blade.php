<div class="modal mymodal fade" tabindex="-1" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true" id="myModal">
    <div class="modal-dialog modal-dialog-centered" role="document" >
        <div class="modal-content">
            <div class="modal-header border-0 p-3">
                <h6 class="modal-title text-dark">Edit Day</h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert alert-danger"  id="error"   style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <div class="modal-body p-3">
                <form id="editDayForm">
                    @csrf
                    <input type="hidden" name="event_session_id" id="event_session_id" value="{{$eventSessionId}}">
                    <input type="hidden" name="event_session_day_id" id="event_session_day_id" value="{{ Arr::get($eventSessionDay,'id') }}">
                    <div class="card-body p-0">
                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="name"><span class="text-danger"> * </span>Day Name</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="name" name="name" value = "@if(old('name')){{old('name')}}@elseif(empty(old('name')) && old('_token')) {{''}}@else{{Arr::get($eventSessionDay,'name')}}@endif " />
                                <small id="nameDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>
                        <div class="form-group row">
                                <label for="start_date_time" class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"> * </span>Start<small class="d-block"> <small> (Date Time)</small></small></label>
                                <div class="col-lg-9">
                                    <input id="start_date_time" name="start_date_time" class="form-control datetime" type="text" placeholder="Start Date Time" readonly="true" value="{{ old('start_date_time') ? old('start_date_time') : (empty(old('start_date_time')) && old('_token') ? '' : Helper::convertDateFormat(Arr::get($eventSessionDay, 'start_date_time'))) }}" />
                                    <small id="start_date_timeDiv" class="text-danger" style="display:none" ></small>
                                </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-12">Duration</label>
                            <div class="form-group mx-auto w-100 col-lg-12 d-flex align-items-center">
                                <div class="input-field">
                                    <input type="text" class="form-control form-control-sm" id="duration_hours" name="duration_hours" value ="@if(old('duration_hours')){{old('duration_hours')}}@elseif(empty(old('duration_hours')) && old('_token')) {{''}}@else{{Helper::separateDuration(Arr::get($eventSessionDay,'duration'),0)}}@endif" />
                                    <small id="duration_hoursDiv" class="text-danger" style="display:none" ></small>
                                </div>
                            <small for="duration_hours" class="text-dark font-weight-normal mb-0 mx-1"><span class="text-danger"> * </span>Hours</small>
                            <div class="input-field">
                                    <input type="text" class="form-control form-control-sm" name="duration_minutes" id="duration_minutes" value ="@if(old('duration_minutes')){{old('duration_minutes')}}@elseif(empty(old('duration_minutes')) && old('_token')) {{''}}@else{{Helper::separateDuration(Arr::get($eventSessionDay,'duration'),1)}}@endif" >
                                    <small id="duration_minutesDiv" class="text-danger" style="display:none" ></small>
                                </div>
                            <small for="duration_minutes" class="text-dark font-weight-normal mb-0 mx-1"><span class="text-danger"> * </span>Minutes</small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="location"  class="text-dark font-weight-normal mb-0 col-lg-4"><span class="text-danger"> * </span>Location</label>
                            <div class="col-lg-8">
                                {!! Helper::getLocationDropdown(Arr::get($eventSessionDay,'location_id')) !!}
                                <small id="locationDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="location"  class="text-dark font-weight-normal mb-0 col-lg-4"><span class="text-danger"></span>Zoom Meeting</label>
                            <div class="col-lg-1">
                            <input type="checkbox" class="form-control form-control-sm" id="zoom_meeting" name="zoom_meeting" value="1" @if(!empty(Arr::get($eventSessionDay,'zoom_meeting_id'))) checked=checked @endif/>
                            </div>
                        </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="editDay()">Submit</button>
                <a href="#" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</a>
            </div>
            </div>
        </div>
    </div>
</div>

<script>
    jQuery.datetimepicker.setDateFormatter({
      parseDate: function(date, format) {
        var d = moment(date, format);
        return d.isValid() ? d.toDate() : false;
      },
      formatDate: function(date, format) {
        return moment(date).format(format);
      }
    });
    
    
    //try to use different date format
    $(".datetime").datetimepicker({
      step: 30, //minutes
      format: 'DD-MM-YYYY H:mm',
      formatTime: "H:mm",
      formatDate: "DD/MM/YYYY",
      minDate : 0,
      minTime:0, //default value set
    
      onSelectDate:function (currentDateTime) {
        var d = new Date();
        var todayDate = d.getDate();
    
       var minTime = 0;
        if (currentDateTime.getDate() != todayDate) { 
            minTime = false;
        }
        else{
            $(this).val( d.getDate()+"-"+(d.getMonth()+1)+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes());

        }
        
            this.setOptions({
            minTime:minTime
        });
      },
    
    });

    function editDay() {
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
            var formData;
            var url;
            url = "{{ route('session.editDaysPerform') }}"; // Change this to the appropriate route name
            formData = new FormData($('#editDayForm')[0]);
            $.ajax({
                url: url,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    $("#success").hide();
                    $('#error').hide();
                    $("#success").html('');
                    $('#error').html('');

                    // Handle success response
                    $('#nameDiv').html('');
                    $('#start_date_timeDiv').html('');
                    $('#duration_hoursDiv').html('');
                    $('#duration_minutesDiv').html('');
                    $('#locationDiv').html('');

                    if(response.errors)
                    {
                        $('#nameDiv').show();
                        $('#nameDiv').append(response.errors.name);
                        $('#start_date_timeDiv').show();
                        $('#start_date_timeDiv').append(response.errors.start_date_time);
                        $('#duration_hoursDiv').show();
                        $('#duration_hoursDiv').append(response.errors.duration_hours);
                        $('#duration_minutesDiv').show();
                        $('#duration_minutesDiv').append(response.errors.duration_minutes);
                        $('#locationDiv').show();
                        $('#locationDiv').append(response.errors.location);
                        $(".loader").hide();

                    }
                    else if (response.status) {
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
                error: function(xhr) {
                    $(".loader").hide();
                }
            });
        }
</script>