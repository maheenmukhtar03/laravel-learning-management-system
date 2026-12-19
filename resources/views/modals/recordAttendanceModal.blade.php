<div class="modal mymodal fade" tabindex="-1" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0 p-3">
                <h6 class="modal-title text-dark">Record Attendance</h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert alert-danger"  id="error"   style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <div class="modal-body p-3">
                <div class="card-body p-0">
                    <form id="attendanceForm">
                        @csrf
                        <div class="d-flex align-items-center attendance-form-profile-sec mb-4 pb-2 border-bottom">
                            @if($participantCount == 1)
                                @if(!empty($participantData->user))
                                    @if(!empty($participantData->user->image))
                                        <img src="{{asset(config('constants.files.profile'))}}/{{$participantData->user->image}}" >
                                    @else
                                        <img src="{{asset('assets/images/logo.png')}}" class="">
                                    @endif
                                    <div class="attendance-form-profile-sec-content">
                                        <p class="mb-0 text-dark"> {{$participantData->user->name}}</p>
                                        <small class="mb-0"> {{$participantData->user->email}} </small>
                                    </div>
                                @endif
                            @else
                            <p class="mb-0 text-dark"> Mark Attendance For <b>{{ $participantCount }}</b> Users </p>  
                            @endif
                        </div>
                        <input type="hidden" id="event_session_id" value="@if($eventSessionData) {{ $eventSessionData->id }} @endif">

                        @if ($eventSessionData->days_exist)
                            @foreach($eventSessionData->eventSessionDays as $eventSessionDay)
                                <div class="form-group row align-items-center">
                                    <label class="text-dark font-weight-normal mb-0 col-lg-4 text-uppercase" for="name">{{ $eventSessionDay->name }}</label>
                                    <input type="hidden" id="event_session_day_id" name="event_session_day_id[]" value="{{ $eventSessionDay->id }}">
                                    <div class="col-lg-8">
                                        <select class="custom-select form-control form-control-sm" id="is_present" name="is_present[]">
                                            <option value="">--SELECT--</option>
                                            @foreach (config('constants.attendance') as $key => $value)
                                                @if(!empty($sessionAttendance[$eventSessionDay->id]))
                                                    <option value="{{ $key }}" selected>{{ $value }}</option>
                                                @else
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        @else 
                            <div class="form-group row align-items-center">
                                <label class="text-dark font-weight-normal mb-0 col-lg-4 text-uppercase" for="name">Attendance</label>
                                <div class="col-lg-8">
                                    <select class="custom-select form-control form-control-sm" id="is_present" name="is_present[]">
                                        <option value="">--SELECT--</option>
                                        @foreach (config('constants.attendance') as $key => $value)
                                            @if(!empty($sessionAttendance[$eventSessionId]))
                                                <option value="{{ $key }}" selected>{{ $value }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        <input type="hidden" id="participant_id" value="{{ $participantIds }}">

                    </div>
                    <div id="attendanceDiv" class="text-danger" style="display:none"></div>
                </form>
                
                <div class="modal-footer text-right">
                    <button class="btn btn-secondary btn-sm" onclick="submitAttendance()">Submit</button>
                    <a href="#" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

function submitAttendance() {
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
    var formData = new FormData($('#attendanceForm')[0]);
    var participantId  = $('#participant_id').val();
    var eventSessionId = $('#event_session_id').val();

    var attendanceStatus=[]; 
        $('select[name="is_present[]"] option:selected').each(function() {
            if(this.value != ""){
                attendanceStatus.push($(this).val());
            };
        });

    var eventSessionDays = $("input[name='event_session_day_id[]']")
            .map(function(){return $(this).val();}).get();

    formData.append('event_session_id', eventSessionId);
    formData.append('participant_id', participantId);
    formData.append('is_present', attendanceStatus);
    formData.append('event_session_day_id', eventSessionDays);

    
    // Send attendance data to the server via AJAX
    $.ajax({
        type: 'POST',
        url: '{{ route('attendance.update') }}',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        success: function (response) {
            $('.loader').show();
            $('#attendanceDiv').html('');
            if (response.errors) {
                $('#attendanceDiv').show();
                $('#attendanceDiv').html(response.errors.is_present);
                $(".loader").hide();
            }
            else if (response.message) 
            {
                toastr.success(response.message);
                setTimeout(() => {
                    
                    window.location.reload();
                }, 3000);
            }
            else 
            {    
                toastr.error(response.message);
                setTimeout(() => {
                    $(".loader").hide();
                }, 3000);
            }
        },
        error: function (xhr, status, error) {
            toastr.error(response.message);
        }
    });
}

    
</script>
    
    
    
    