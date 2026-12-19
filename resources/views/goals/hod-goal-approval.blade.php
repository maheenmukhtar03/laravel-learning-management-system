@extends('layouts.master')
@section('title', 'Approve Goals')

@section('content')

@if(!empty($isHr) )
    @php $hodFeedbackDisabled = "disabled = true"; @endphp
@else 
    @php $hodFeedbackDisabled = ""; @endphp
@endif


<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Approve Goals</h4>
    </div>
    <a href="{{ route('goals.assign.form', ['id' => $goalObjectives->id]) }}" class="btn btn-sm btn-secondary" style="margin-right: 10px;">Assigned Employees</a>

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
    <input type="hidden" name="goal_objective_id" id="goal_objective_id" value="{{ Arr::get($goalObjectives,'id') }}">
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