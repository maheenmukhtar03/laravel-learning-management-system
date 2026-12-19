@extends('layouts.master')
@section('content')
<link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet">

<link href="{{ asset('assets/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
@if(!empty($assignVisible))
    <div class="d-flex justify-content-between mb-4">
        <div class="col-lg-9">
            <div class="overview-wrap">
                <h4 class="font-weight-normal">Assign Goals</h4>
            </div>
        </div>
    </div>
    <form id="assignGoals">
        @csrf
        <input type="text" name="goal_objective_id" hidden id="goal_objective_id" value="{{ $goalObjectiveId }}">
        
        <div class="row mb-3">
            <div class="col-sm-12">
                <label for="employees" class="col-sm-12 col-form-label">Assign "<b>{{ Arr::get($goalObjective->first(),'title') }}</b>" to Employees:</label>
                <select class="form-control tokenizationSelect2" multiple="true" id="employees" name="employees[]"></select>
            </div>
            <div id="employeesDiv" class="text-danger" style="display:none"></div>
        </div>
        
        <div class="row">
            <div class="col-sm-12 d-flex justify-content-end">
                <a href="/goals" class="btn btn-sm btn-default" style="margin-right: 10px;">Cancel</a>
                <button class="btn btn-sm btn-secondary" style="margin-right: 10px;">Assign</button>
            </div>
        </div>
    </form>
@endif
<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-12">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Assigned Employees for "<b>{{ Arr::get($goalObjective->first(),'title') }}</b>"</h4>
            <table class="table table-striped">
                <tr>
                    <th>Employee Name</th>
                    <th>Employee ID</th>
                    <th>Assigned By</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Date of Joining</th>
                </tr>
                @foreach($assignedEmployees as $employee)
                    <tr>
                        <td>{{ $employee->user->name }}</td>
                        <td>{{ $employee->user->employee_id }}</td>
                        <td>{{ $employee->assignedBy->name }}</td>
                        <td>{{ $employee->user->department }}</td>
                        <td>{{ $employee->user->email }}</td>
                        <td>{{ $employee->user->location }}</td>
                        <td>{{ $employee->user->joining_date }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        @if(!empty($assignVisible))
            @if($goalStatusId==(config('constants.goal_status_id.goals_assigned')) && count($assignedEmployees)>0)
                <form id="sendToHOD">
                    @csrf
                    <input type="text" name="goal_objective_id" hidden id="goal_objective_id" value="{{ $goalObjectiveId }}">
                    <div class="col-sm-12 d-flex justify-content-end">
                        <button class="btn btn-sm btn-secondary" style="margin-right: 10px;">Send to HOD</button>
                    </div>
                </form>
            @else
                <div class="col-sm-12 d-flex justify-content-end">
                    <button disabled class="btn btn-sm btn-secondary" style="margin-right: 10px;">Sent to HOD</button>
                </div>
            @endif
        @endif
    </div>
</div>

<script>

    var length = 3;
    $(document).ready(function() {
        initializeSelect2();
    });

    function initializeSelect2() {
        $(".tokenizationSelect2").select2({
            tokenSeparators: [','],
            minimumInputLength: length,
            placeholder: "Enter name, email or employee code...",
            ajax: {
                url: function(params) {
                    return "{{ route('team.search', ['managerId' => $managerEmployeeId]) }}";
                },
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            var text = item.employee_id + ' ' + item.name;

                            if (item.email) {
                                text += ' (' + item.email + ')';
                            }
                            if (item.position) {
                                text += ' (' + item.position + ')';
                            }
                            if (item.department){
                                text += '(' + item.department + ')';
                            }

                            return {
                                text: text,
                                id: item.id,
                                email: item.email,
                                username: item.name,
                                personnel_code: item.employee_id,
                                position: item.position,
                                department: item.department
                            };
                        })
                    };
                },
                cache: true
            }
        });
    }

    $("#assignGoals").on("submit", function(event) {
    event.preventDefault();
    
    var goal_objective_id = $("#goal_objective_id").val().trim();
    var assignedTo = $(".tokenizationSelect2").val() || []; // Ensure it's an array

    $.ajax({
        url: "{{ route('goals.assign.perform') }}",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: { 
            goal_objective_id: goal_objective_id,
            assignedTo: assignedTo,
        },
        success: function(response) {
            $(".loader").show();
            $('#employeesDiv').hide().html(''); // Clear previous error messages

            if (response.success) {
                toastr.success(response.message);
                setTimeout(() => {
                    window.location.reload(); // Redirect on success
                }, 2000);
            } else {
                toastr.error(response.message); // Show error message
            }
        },
        error: function(xhr) {
            $(".loader").hide();
            // Handle unexpected errors
            if (xhr.responseJSON && xhr.responseJSON.message) {
                toastr.error(xhr.responseJSON.message); // Display error message from server
            } else {
                toastr.error('An unexpected error occurred.'); // Fallback error message
            }
        }
    });
});

$("#sendToHOD").on("submit", function(event) {
    event.preventDefault();
    
    var goal_objective_id = $("#goal_objective_id").val().trim();

    $.ajax({
        url: "{{ route('send.to.hod') }}",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: { 
            goal_objective_id: goal_objective_id,
        },
        success: function(response) {
            $(".loader").show();
            $('#employeesDiv').hide().html(''); // Clear previous error messages
            
            toastr.success(response.message);
            setTimeout(() => {
                window.location.reload(); // Redirect on success
            }, 2000);

        },
        error: function(xhr) {
            $(".loader").hide();
            // Handle unexpected errors
            if (xhr.responseJSON && xhr.responseJSON.message) {
                toastr.error(xhr.responseJSON.message); // Display error message from server
            } else {
                toastr.error('An unexpected error occurred.'); // Fallback error message
            }
        }
    });
});

</script>

@endsection
