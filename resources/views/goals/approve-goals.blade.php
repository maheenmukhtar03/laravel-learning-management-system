@extends('layouts.master')
@section('title', 'Approve Goals')

@section('content')

@if(!empty($isHod) || !empty($isHr) ) 
    @php $employeeApprovalDisabled = "disabled = true"; @endphp
@else 
    @php $employeeApprovalDisabled = ""; @endphp
@endif

@if(!empty($isHr) )
    @php $hodFeedbackDisabled = "disabled = true"; @endphp
@else 
    @php $hodFeedbackDisabled = ""; @endphp
@endif


<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Approve Goals</h4>
    </div>
</div>

<div class="container mb-2">
    <div class="row mb-2">
        <!-- Start Month -->
        <div class="col-md-6">
            <div class="p-3 border bg-light">
                <strong>Employee code:</strong> @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'employee_id')}}@else {{Arr::get($user,'employee_id')}} @endif
            </div>
        </div>

        <!-- Start Year -->
        <div class="col-md-6">
            <div class="p-3 border bg-light">
                <strong>Name:</strong>
                @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'name')}}@else {{Arr::get($user,'name')}} @endif
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <div class="p-3 border bg-light">
                <strong>Designation:</strong> @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'title_id')}}@else {{Arr::get($user,'title_id')}} @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 border bg-light">
                <strong>Line Manager:</strong>
                @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'reporting_manager_name')}} @elseif(empty($isEmployeeRoleTypeSet)){{Arr::get($user,'reporting_manager_name')}} @else N/A @endif
                {{-- @if(!empty($isEmployeeRoleTypeSet) && !empty($assignedByData->assignedBy->name)){{ $assignedByData->assignedBy->name }}@else {{ $assignedByData->assignedBy->name }} @endif --}}
            </div>
        </div>
    </div>
</div>

<table class="table table-striped " border="1" class="mb-2">
    <thead>
    <tr>
        <th width="20%">FUNCTIONAL OBJECTIVES & GOALS (Weightage: 80%)</th>
        <th width="65%">KPI / Success Criteria</th>
        <th width="5%">WEIGHTAGE</th>
    </tr>
    </thead>
    <tbody>
        @if(count($functional) > 0)
            @foreach($functional as $goalData)
                <tr>
                    <td>{{ Arr::get($goalData,'title') }}</td>
                    <td>{!! Arr::get($goalData,'description') !!}</td>
                    <td>{{ Arr::get($goalData,'weightage') }}%</td>
                </tr>
            @endforeach
        @else
                <tr>
                    <td colspan="9" align="center">!!No Record Found!!</td>
                </tr>
        @endif    
    </tbody>
</table>

<table class="table table-striped " border="1">
    <thead>
    <tr>
        <th width="20%">BEHAVIOURAL COMPETENCE (Weightage: 20%)</th>
        <th width="65%">KPI / Success Criteria</th>
        <th width="5%">WEIGHTAGE</th>
    </tr>
    </thead>
    <tbody>
        @if(count($behavioural) > 0)
            @foreach($behavioural as $goalData)
                <tr>
                    <td>{{ Arr::get($goalData,'title') }}</td>
                    <td>{!! Arr::get($goalData,'description') !!}</td>
                    <td>{{ Arr::get($goalData,'weightage') }}%</td>
                </tr>
            @endforeach
        @else
                <tr>
                    <td colspan="9" align="center">!!No Record Found!!</td>
                </tr>
        @endif    

        
    </tbody>
</table>

@if(!empty($isHr)) 
    @php 
        // Adjust goalStatusId only for goal_approval select
        $adjustedGoalStatus = $goalStatusId - 1;
    @endphp
@endif

@if(!empty($goalObjectives))
    <div class="form-row">
        <div class="col-2">
            <label for="colFormLabelSm" class="col-form-label col-form-label-sm">Employee Goal Approval</label>
        </div>
        <div class="col-2">
            <select name="goal_approval" id="goal_approval" {{$employeeApprovalDisabled}}>
                <option value=''>--Select--</option>
                @if(!empty($goalApprovalRemarks))
                    @foreach($goalApprovalRemarks as $key=>$value)
                        @if($goalStatusId == $key && !empty($isHod))
                            <option value="{{ $key }}" selected>{{ $value }}</option>
                        @elseif(!empty($isHr) && $adjustedGoalStatus == $key)
                            <option value="{{ $key }}" selected>{{ $value }}</option>
                        @else
                            <option value="{{$key}}">{{$value}}</option>
                        @endif
                    @endforeach
                @endif
            </select>
            <small class="employeeGoalApprovalDiv text-danger" style="display:none" ></small>
            <div class="col-2">
                <label for="colFormLabelSm" class="col-form-label col-form-label-sm">Employee Remarks</label>
            </div>
            <div>
                <textarea  id="employee_remarks" name="employee_remarks" rows="3" cols="50" {{$employeeApprovalDisabled}}>{{$employeeFeedback}}</textarea>
                <small class="employeeRemarksDiv text-danger" style="display:none" ></small>
            </div>
        </div>
    </div>
@endif

@if(!empty($goalObjectives))
    <input type="hidden" name="goal_objective_id" id="goal_objective_id" value="{{ Arr::get($goalObjectives,'id') }}">
    <input type="hidden" name="goal_approval_id" id="goal_approval_id" value="{{ $goalApprovalId }}">
@endif

@if(!empty($goalObjectives))
    <div class="mb-3 text-right">
        @if(!$isEmployeeRoleTypeSet)
            <button class="btn btn-secondary btn-sm" onclick="employeeGoalApprove()">Submit</button>
        @endif    
    </div>
@endif

@if(!empty($isHod) || !empty($isHr))
    @if(!empty($goalObjectives))
        <div class="form-row">
            <div class="col-2">
                <label for="colFormLabelSm" class="col-form-label col-form-label-sm">HOD Signs Off:</label>
            </div>
            <div class="col-2">
                <select name="hod_signs_off" id="hod_signs_off" {{$hodFeedbackDisabled}}>
                    <option value=''>--Select--</option>
                    @if(!empty($hodReviewsSignsOff))
                        @foreach($hodReviewsSignsOff as $key=>$value)
                            @if($goalStatusId == $key && !empty($isHr))
                                <option value="{{ $key }}" selected>{{ $value }}</option>
                            @else
                                <option value="{{$key}}">{{$value}}</option>
                            @endif
                        @endforeach
                    @endif
                </select>
                <small class="hodSignsOffDiv text-danger" style="display:none" ></small>
            </div>
            <div class="col-2">
                <label for="colFormLabelSm" class="col-form-label col-form-label-sm">HOD Final Assessment:</label>
            </div>
            <div>
                <textarea  id="hod_feedback" name="hod_feedback" rows="3" cols="50" {{$hodFeedbackDisabled}}>{{$hodFeedback}}</textarea>
                <small class="hodFeedbackDiv text-danger" style="display:none" ></small>
            </div>
            <div class="col-1">
                @if($isHod) <button class="btn btn-secondary btn-sm" onclick="hodGoalApprove()">Submit</button> @endif
            </div>
        </div>
    @endif 
@endif 


@if(!empty($isHr))
    @if(!empty($goalObjectives))
        <div class="form-row">
            <div class="col-2">
                <label for="colFormLabelSm" class="col-form-label col-form-label-sm">HR Assessment:</label>
            </div>
            <div class="col-2">
                <select name="hr_assessment" id="hr_assessment">
                    <option value=''>--Select--</option>
                    @if(!empty($hrReviewStatuses))
                        @foreach($hrReviewStatuses as $key=>$value)
                                <option value="{{$key}}">{{$value}}</option>
                        @endforeach
                    @endif
                </select>
                <small class="hrAssessmentDiv text-danger" style="display:none" ></small>
            </div>
            <div class="col-2">
                <button class="btn btn-secondary btn-sm" onclick="hrGoalApprove()">Submit</button>
            </div>
        </div>
    @endif 
@endif 


@endsection


<script>
    function employeeGoalApprove()
    {
    
        $(".loader").show();
        var isValid = true;

        var goal_objective_id = $('#goal_objective_id').val();

        var employee_remarks = $('#employee_remarks').val();

        if (employee_remarks !== "") 
        {
            $(".employeeRemarksDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .hodFinalAssessmentDiv
            $(".employeeRemarksDiv").text("This field is required.").show();
            $(".loader").hide();
        }

        var goal_approval = $('#goal_approval').val();

        if (goal_approval !== "") 
        {
            $(".employeeGoalApprovalDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .hodSignsOffDiv
            $(".employeeGoalApprovalDiv").text("This field is required.").show();
            $(".loader").hide();
        }

        if (isValid) 
        {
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
                var url;
                url = "{{ route('goal.employee.approval') }}"; // Change this to the appropriate route name
    
                $.ajax({
                        url: url,
                        method: "POST",
                        data: JSON.stringify({ 
                            goal_approval: goal_approval,  // Pass the array directly as JSON
                            goal_objective_id:goal_objective_id,
                            employee_remarks:employee_remarks,
                        }),      
                        processData: false,
                        contentType: 'application/json', // Set the correct content type for JSON
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) 
                        {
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
                        error: function(xhr) {
                            $(".loader").hide();
                        }
                    });
        }
    }


    function hodGoalApprove()
    {
        var isValid = true;
        $(".loader").show();

        var hod_signs_off = $('#hod_signs_off').val();
        var goal_objective_id = $('#goal_objective_id').val();
        var goal_approval_id = $('#goal_approval_id').val();
        
        if (hod_signs_off !== "") 
        {
            $(".hodSignsOffDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .hodSignsOffDiv
            $(".hodSignsOffDiv").text("This field is required.").show();
            $(".loader").hide();
        }
        var hod_feedback = $('#hod_feedback').val(); //
        if (hod_feedback !== "") 
        {
            $(".hodFeedbackDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .hodFinalAssessmentDiv
            $(".hodFeedbackDiv").text("This field is required.").show();
            $(".loader").hide();
        }


        if (isValid) 
        {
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
            var url;
            url = "{{ route('goal.hod.approval') }}";

            $.ajax({
                url: url,
                method: "POST",
                data: JSON.stringify({ 
                    goal_approval_id:goal_approval_id,
                    hod_signs_off:hod_signs_off,
                    hod_feedback:hod_feedback,
                    goal_objective_id:goal_objective_id
                }),      
                processData: false,
                contentType: 'application/json', // Set the correct content type for JSON
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    if (response.status) {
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
    }

    function hrGoalApprove()
    {
        var isValid = true;
        $(".loader").show();

        var hr_assessment = $('#hr_assessment').val();
        var goal_objective_id = $('#goal_objective_id').val();
        var goal_approval_id = $('#goal_approval_id').val();

        console.log(hr_assessment);

        if (hr_assessment !== "") 
        {
            $(".hrAssessmentDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .hodSignsOffDiv
            $(".hrAssessmentDiv").text("This field is required.").show();
            $(".loader").hide();
        }

        if (isValid) 
        {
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
            var url;
            url = "{{ route('goal.hr.approval') }}";
                    
            $.ajax({
                    url: url,
                    method: "POST",
                    data: JSON.stringify({ 
                        goal_approval_id:goal_approval_id,
                        hr_assessment:hr_assessment,
                        goal_objective_id:goal_objective_id
                    }),      
                    processData: false,
                    contentType: 'application/json', // Set the correct content type for JSON
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if (response.status) {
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
    }


</script>