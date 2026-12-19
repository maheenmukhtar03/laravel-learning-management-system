<div class="row">
    <div class="col-md-12">
        <div class="bg-light p-4 rounded">

        <div class="d-flex justify-content-between ">

            <div class="filters-forms col-lg-3">
                <form id="sessionFilterForm">
                    @csrf
                    <div class="form-group row align-items-center d-flex flex-column mb-0">
                        <small for="title" class="col-lg-12 font-weight-normal my-1">Select Session:</small>
                        <div class="col-lg-12 my-1">
                            <select id="sessionFilter" name="selected_session" class="form-control form-control-sm">
                                @if(!empty($sessions))
                                    <option value="">All Sessions</option>
                                    @foreach($sessions as $session)
                                        @if(!empty($selected_session) && $selected_session == $session->id)
                                            <option value="{{ $session->id }}" selected>{{ $session->name }}</option>
                                        @else
                                            <option value="{{ $session->id }}">{{ $session->name }}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            <button type="submit" class="btn btn-sm btn-secondary my-2">Apply Filter</button>
                        </div>
                    </div>    
                </form>
            </div>  

            <div class="export-records-btns d-flex justify-content-end">
                <div class="d-flex flex-column">
                    <div class="action-btns">
                        <form action="{{ route('export.csv') }}" method="post">
                                @csrf
                                <input type="hidden" value="{{ $event->id }}" name="event_id">
                                <button type="submit" class="bg-transparent btn"><span><i class="fa fa-file-export"></i> Export CSV </span></button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        
                    
            <table class="table table-striped" id="attendanceTable">
                <thead>
                    <tr>
                        <td width="5%">
                            @if(!empty($selected_session))
                                <input type="checkbox" id="selectAll">
                            @else
                                <input type="checkbox" disabled="true" id="selectAll">
                            @endif
                        </td>
                        <td width="20%">Employee Code</td>
                        <td width="20%">Name</td>
                        <td width="20%">Email</td>
                        <td width="20%">Session</td>
                        <td width="20%">Attendance By Day</td>
                        <td width="20%">Attendance</td>
                    </tr>
                </thead>                
                <tbody>
                    @if(empty($selected_session))
                        <small style="color: red">Kindly specify the session for processing bulk attendance.</small>
                    @endif
                    @if(count($participant_attendance) > 0)
                        @foreach($participant_attendance as $participant)
                        <div>
                            <button onclick="attendanceRecord()"  id="recordAttendanceButton" style="display: none;" type="submit" class="bg-transparent btn"><i class="fas fa-pencil-alt"></i>Record Attendance</button>
                        </div>
                            <tr class="participant-row">
                                <td>
                                    @if(!empty($selected_session))
                                        <input type="checkbox" class="attendance-checkbox" data-participant-id="{{ $participant->participant_id }}" data-event-session-id ="{{ $participant->event_session_id }}">
                                    @else
                                        <input type="checkbox" class="attendance-checkbox" disabled="true" data-participant-id="{{ $participant->participant_id }}" data-event-session-id ="{{ $participant->event_session_id }}">
                                    @endif
                                </td>
                                <td>
                                    {{ $participant->employee_id }}
                                </td>
                                <td>
                                    {{ $participant->user_name }}
                                </td>
                                <td>
                                    {{ $participant->user_email }}
                                </td>
                                <td>
                                    {{ $participant->session_name }}
                                </td>
                                <td>
                                    @if($participant->session_days_count)
                                        {{ $participant->present}} out of {{$participant->session_days_count}} days
                                    @endif
                                </td>
                                <td>
                                    @if($participant->is_present !== null)
                                        {!! config('constants.attendance.'.$participant->is_present) !!}
                                    @else
                                        {!! config('constants.attendance.0') !!}
                                    @endif 
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" align="center">!!No Record Found!!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $participants->links() }}
</div>

<script>

function recordAttendance(url) {

        $('#modal_content').html('');

        // console.log(url);
        modalOpenAjax(url)
}

</script>
<script>
    var selectedParticipantIds = [];
    var selectedEventSessionIds = [];

    // Function to toggle the visibility of the record attendance button
    function toggleRecordButtonVisibility() {
        var anyCheckboxChecked = $(".attendance-checkbox:checked").length > 0;
        $("#recordAttendanceButton").toggle(anyCheckboxChecked);
    }

    // Function to update selected participant IDs and event session IDs
    function updateSelectedIds() {
        selectedParticipantIds = [];
        selectedEventSessionIds = [];

        $(".attendance-checkbox:checked").each(function() {
            var participantId = $(this).data("participant-id");
            var eventSessionId = $(this).data("event-session-id");
            selectedParticipantIds.push(participantId);
            selectedEventSessionIds.push(eventSessionId);
        });
    }

    // Select All functionality
    $("#selectAll").click(function(){
        $(".attendance-checkbox").prop('checked', $(this).prop('checked'));
        updateSelectedIds();
        toggleRecordButtonVisibility();
    });

    // Individual checkbox click event
    $(".attendance-checkbox").click(function(){
        updateSelectedIds();
        toggleRecordButtonVisibility();
    });

    function attendanceRecord() {
        var selectedSession = {!! ($selected_session) !!};
        if (selectedParticipantIds.length > 0) {
            var baseUrl = "/record-attendance-form";
            // Construct the URL with array parameters
            var url = baseUrl + '/' + selectedParticipantIds.join(',') + '/' + selectedSession;
            recordAttendance(url);
        } else {
            alert("Please select at least one participant to record attendance.");
        }
    }
</script>