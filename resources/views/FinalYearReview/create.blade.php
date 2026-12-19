@extends('layouts.master')
@section('title', 'Final Year Review')

@section('content')


@if(!empty($isLineManager) || !empty($isHod) || !empty($isHr) ) 
    @php $selfAssessmentDisabled = "disabled = true"; @endphp
@else 
    @php $selfAssessmentDisabled = ""; @endphp
@endif


@if(!empty($isHod) || !empty($isHr) )
    @php $managerFeedbackDisabled = "disabled = true"; @endphp
@else 
    @php $managerFeedbackDisabled = ""; @endphp
@endif

@if(!empty($isHr) )
    @php $hodFeedbackDisabled = "disabled = true"; @endphp
@else 
    @php $hodFeedbackDisabled = ""; @endphp
@endif


<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Final Year Review</h4>
    </div>
</div>

<div class="bg-light p-4 rounded">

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
            <!-- Start Month -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Designation:</strong> @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'position')}} @elseif(empty($isEmployeeRoleTypeSet)){{Arr::get($user,'position')}} @else N/A @endif
                </div>
            </div>

            <!-- Start Year -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Line Manager:</strong>
                    @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'reporting_manager_name')}} @elseif(empty($isEmployeeRoleTypeSet)){{Arr::get($user,'reporting_manager_name')}} @else N/A @endif
                    {{-- @if(!empty($isEmployeeRoleTypeSet)){{ Arr::get($assignedByData->assignedBy,'name') }} @elseif(empty($isEmployeeRoleTypeSet)) {{ Arr::get($assignedByData->assignedBy,'name') }} @else N/A @endif --}}
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Start Month -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Start:</strong> @if(Arr::get($goalObjectives,'start_date')){{date('M, Y', strtotime(Arr::get($goalObjectives,'start_date')))}} @endif
                </div>
            </div>

            <!-- Start Year -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>End:</strong>@if(Arr::get($goalObjectives,'end_date')) {{date('M, Y', strtotime(Arr::get($goalObjectives,'end_date')))}} @endif
                </div>
            </div>
        </div>

        <h4 class="text-center">Kindly submit your review by {{ $finalYearEndDate }}</h4>

    </div>

        <table class="table table-striped " border="1" class="mb-2">
            <thead>
            <tr>
                <th width="15%">FUNCTIONAL OBJECTIVES & GOALS (Weightage: 80%)</th>
                <th width="40%">KPI / Success Criteria</th>
                <th width="5%">WEIGHTAGE</th>
                <th width="5%">SELF RATING (ANNUAL) (Achievement % 0-150 %)</th>
                <th width="20%">EMPLOYEE REMARKS</th>
                @if($isEmployeeRoleTypeSet)
                    <th width="5%">MANAGER RATING (Achievement % 0-150%)</th>
                    <th width="20%">MANAGER'S REMARKS</th>
                @endIf
            </tr>
            </thead>
            <tbody>
                @if(count($functional) > 0)
                    @foreach($functional as $finalYearReviewData)
                        <tr>
                            <td>{{ Arr::get($finalYearReviewData,'title') }}</td>
                            <td>{!! Arr::get($finalYearReviewData,'description') !!}</td>
                            <td>{{ Arr::get($finalYearReviewData,'weightage') }}</td>
                            @if(count($finalYearReviewData['finalYearFeedbacks']) > 0)
                                @foreach($finalYearReviewData['finalYearFeedbacks'] as $feedback)
                                    <td>
                                        <input type="number" name="self_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} min="1" max="150" value="{{ Arr::get($feedback,'self_rating') ?? '' }}">%
                                        <small class="selfRatingDiv text-danger" style="display:none"></small>
                                    </td>
                                    <td>
                                        <textarea name="self_assessment[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} rows="6" cols="30">@if(!empty($feedback)){{ Arr::get($feedback,'self_assessment') }}@endif</textarea>
                                        <small class="selfAssessmentDiv text-danger" style="display:none"></small>
                                    </td>
                                    @if($isEmployeeRoleTypeSet)
                                        <td>
                                            <input type="number" name="manager_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} min="1" max="150" value="{{ Arr::get($feedback,'manager_rating') ?? '' }}">%
                                            <small class="managerRatingDiv text-danger" style="display:none"></small>
                                        </td>
                                        <td>
                                            <textarea name="manager_feedback[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} rows="6" cols="30">@if(!empty($feedback)){{ Arr::get($feedback,'manager_feedback') }}@endif</textarea>
                                            <small class="managerFeedbackDiv text-danger" style="display:none"></small>
                                        </td>
                                    @endif
                                @endforeach
                            @else
                                <td>
                                    <input type="number" name="self_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} min="1" max="150" value="">%
                                    <small class="selfRatingDiv text-danger" style="display:none"></small>
                                </td>
                                <td>
                                    <textarea name="self_assessment[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} rows="6" cols="30"></textarea>
                                    <small class="selfAssessmentDiv text-danger" style="display:none"></small>
                                </td>
                                @if($isEmployeeRoleTypeSet)
                                    <td>
                                        <input type="number" name="manager_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} min="1" max="150" value="">%
                                        <small class="managerRatingDiv text-danger" style="display:none"></small>
                                    </td>
                                    <td>
                                        <textarea name="manager_feedback[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} rows="6" cols="30"></textarea>
                                        <small class="managerFeedbackDiv text-danger" style="display:none"></small>
                                    </td>
                                @endif
                            @endif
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
                <th width="15%">BEHAVIOURAL COMPETENCE (Weightage: 20%)</th>
                <th width="40%">KPI / Success Criteria</th>
                <th width="5%">WEIGHTAGE</th>
                <th width="5%">SELF RATING (ANNUAL) (Achievement % 0-150 %)</th>
                <th width="20%">EMPLOYEE REMARKS</th>
                @if($isEmployeeRoleTypeSet)
                    <th width="5%">MANAGER RATING (Achievement % 0-150%)</th>
                    <th width="20%">MANAGER'S REMARKS</th>
                @endif
            </tr>
            </thead>
            <tbody>
                @if(count($behavioural) > 0)
                    @foreach($behavioural as $finalYearReviewData)
                        <tr>
                                <td>{{ Arr::get($finalYearReviewData,'title') }}</td>
                                <td>{!! Arr::get($finalYearReviewData,'description') !!}</td>
                                <td>{{ Arr::get($finalYearReviewData,'weightage') }}</td>
                                @if(count($finalYearReviewData['finalYearFeedbacks']) > 0)
                                    @foreach($finalYearReviewData['finalYearFeedbacks'] as $feedback)
                                        <td>
                                            <input type="number" name="self_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} min="1" max="150" value="{{ Arr::get($feedback,'self_rating') ?? '' }}">%
                                            <small class="selfRatingDiv text-danger" style="display:none"></small>
                                        </td>
                                        <td>
                                            <textarea name="self_assessment[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} rows="6" cols="30">@if(!empty($feedback)){{ Arr::get($feedback,'self_assessment') }}@endif</textarea>
                                            <small class="selfAssessmentDiv text-danger" style="display:none"></small>
                                        </td>
                                        @if($isEmployeeRoleTypeSet)
                                            <td>
                                                <input type="number" name="manager_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} min="1" max="150" value="{{ Arr::get($feedback,'manager_rating') ?? '' }}">%
                                                <small class="managerRatingDiv text-danger" style="display:none"></small>
                                            </td>
                                            <td>
                                                <textarea name="manager_feedback[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} rows="6" cols="30">@if(!empty($feedback)){{ Arr::get($feedback,'manager_feedback') }}@endif</textarea>
                                                <small class="managerFeedbackDiv text-danger" style="display:none"></small>
                                            </td>
                                        @endif
                                    @endforeach
                                @else
                                    <td>
                                        <input type="number" name="self_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} min="1" max="150" value="">%
                                        <small class="selfRatingDiv text-danger" style="display:none"></small>
                                    </td>
                                    <td>
                                        <textarea name="self_assessment[{{ Arr::get($finalYearReviewData,'id') }}]" {{$selfAssessmentDisabled}} rows="6" cols="30"></textarea>
                                        <small class="selfAssessmentDiv text-danger" style="display:none"></small>
                                    </td>
                                    @if($isEmployeeRoleTypeSet)
                                        <td>
                                            <input type="number" name="manager_rating[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} min="1" max="150" value="">%
                                            <small class="managerRatingDiv text-danger" style="display:none"></small>
                                        </td>
                                        <td>
                                            <textarea name="manager_feedback[{{ Arr::get($finalYearReviewData,'id') }}]" {{$managerFeedbackDisabled}} rows="6" cols="30"></textarea>
                                            <small class="managerFeedbackDiv text-danger" style="display:none"></small>
                                        </td>
                                    @endif
                                @endif
                        </tr>
                    @endforeach
                @else
                        <tr>
                            <td colspan="9" align="center">!!No Record Found!!</td>
                        </tr>
                @endif    

                
            </tbody>
        </table>

        <input type="hidden" name="final_year_review_id" id="final_year_review_id" value="{{ $finalYearReviewId }}">
        @if(!empty($goalObjectives))
        <input type="hidden" name="goal_objective_id" id="goal_objective_id" value="{{Arr::get($goalObjectives,'id') }}">
            <div class="mb-3 text-right">
                @if($isLineManager)
                    <button class="btn btn-secondary btn-sm" onclick="finalYearManagerReview()">Submit</button>
                @elseif(!$isEmployeeRoleTypeSet)
                    <button class="btn btn-secondary btn-sm" onclick="finalYearSelfAssessmentReview()">Submit</button>
                @endif    
            </div>
        @endif  
    
</div>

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
                            @if($finalYearReviewStatusId == $key && !empty($isHr))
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
                <textarea  id="hod_final_assessment" name="hod_final_assessment" rows="3" cols="50" {{$hodFeedbackDisabled}}>{{$hodFinalAssessment}}</textarea>
                <small class="hodFinalAssessmentDiv text-danger" style="display:none" ></small>
            </div>
            <div class="col-1">
                @if($isHod) <button class="btn btn-secondary btn-sm" onclick="finalYearHodReview()">Submit</button> @endif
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
                <button class="btn btn-secondary btn-sm" onclick="finalYearHrReview()">Submit</button>
            </div>
        </div>
    @endif 
@endif 

@endsection


<script>

function finalYearSelfAssessmentReview()
{
    $(".loader").show();
    var isValid = true;

    var self_rating = [];
    $("input[name^='self_rating']").each(function() {
        var nameAttr = $(this).attr('name'); // Get the name attribute (e.g., 'self_rating[1]')
        var key = nameAttr.match(/\[(\d+)\]/)[1]; // Extract the number inside the brackets
        var value = $(this).val().trim(); // Get the selected value and trim whitespace
        if (value !== "") {
            if (value < 0 || value > 150) {
                $(this).next(".selfRatingDiv").text("Please enter a number between 0 and 150.").show();
            }
            else
            {
                self_rating.push({ key: key, value: value }); // Push an object with key and value into the array
                $(this).next(".selfRatingDiv").hide();
            }
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .selfRatingDiv
            $(this).next(".selfRatingDiv").text("This field is required.").show();
            $(".loader").hide();
        }
    });

    var self_assessment = [];
    $("textarea[name^='self_assessment']").each(function() {
        var nameAttr = $(this).attr('name'); // Get the name attribute (e.g., 'self_assessment[1]')
        var key = nameAttr.match(/\[(\d+)\]/)[1]; // Extract the number inside the brackets
        var value = $(this).val().trim(); // Get the selected value and trim whitespace
        if (value !== "") {
            self_assessment.push({ key: key, value: value }); // Push an object with key and value into the array
            $(this).next(".selfAssessmentDiv").hide();
        }
        else
        {
            isValid = false;
            // Show error message in the nearest .selfRatingDiv
            $(this).next(".selfAssessmentDiv").text("This field is required.").show();
            $(".loader").hide();
        }
    });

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
        url = "{{ route('final.year.self.assessment.review') }}"; // Change this to the appropriate route name
   
        $.ajax({
                url: url,
                method: "POST",
                data: JSON.stringify({ 
                    self_assessment: self_assessment,  // Pass the array directly as JSON
                    self_rating:self_rating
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


function finalYearManagerReview()
{
    $(".loader").show();
    var isValid = true;

    var manager_rating = [];
        $("input[name^='manager_rating']").each(function() {
            var nameAttr = $(this).attr('name'); // Get the name attribute (e.g., 'manager_rating[1]')
            var key = nameAttr.match(/\[(\d+)\]/)[1]; // Extract the number inside the brackets
            var value = $(this).val().trim(); // Get the selected value and trim whitespace
            if (value !== "") {
                manager_rating.push({ key: key, value: value }); // Push an object with key and value into the array
                $(this).next(".managerRatingDiv").hide();
            }
            else
            {
                isValid = false;
                // Show error message in the nearest .selfRatingDiv
                $(this).next(".managerRatingDiv").text("This field is required.").show();
                $(".loader").hide();
            }
        });
        
        var manager_feedback = [];
        $("textarea[name^='manager_feedback']").each(function() {
            var nameAttr = $(this).attr('name'); // Get the name attribute (e.g., 'manager_feedback[1]')
            var key = nameAttr.match(/\[(\d+)\]/)[1]; // Extract the number inside the brackets
            var value = $(this).val().trim(); // Get the selected value and trim whitespace
            if (value !== "") {
                manager_feedback.push({ key: key, value: value }); // Push an object with key and value into the array 
                $(this).next(".managerFeedbackDiv").hide();
            }
            else
            {
                isValid = false;
                // Show error message in the nearest .selfRatingDiv
                $(this).next(".managerFeedbackDiv").text("This field is required.").show();
                $(".loader").hide();
            }
        });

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
        url = "{{ route('final.year.manager.review') }}"; // Change this to the appropriate route name

        var final_year_review_id = $('#final_year_review_id').val();

        $.ajax({
                url: url,
                method: "POST",
                data: JSON.stringify({ 
                    manager_feedback: manager_feedback,  // Pass the array directly as JSON
                    manager_rating:manager_rating,
                    final_year_review_id:final_year_review_id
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

function finalYearHodReview()
{
    $(".loader").show();
    var isValid = true;
    var hod_signs_off           = $('#hod_signs_off').val();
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

    var hod_final_assessment    = $('#hod_final_assessment').val();
    if (hod_final_assessment !== "") 
    {
        $(".hodFinalAssessmentDiv").hide();
    }
    else
    {
        isValid = false;
        // Show error message in the nearest .hodFinalAssessmentDiv
        $(".hodFinalAssessmentDiv").text("This field is required.").show();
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
        url = "{{ route('final.year.hod.review') }}";

        var final_year_review_id = $('#final_year_review_id').val();
        
        $.ajax({
            url: url,
            method: "POST",
            data: JSON.stringify({ 
                final_year_review_id:final_year_review_id,
                hod_signs_off:hod_signs_off,
                hod_final_assessment:hod_final_assessment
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

function finalYearHrReview()
{
    var isValid = true;
    $(".loader").show();

    var hr_assessment = $('#hr_assessment').val();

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
        url = "{{ route('final.year.hr.review') }}";

        var final_year_review_id = $('#final_year_review_id').val();
    
    
        $.ajax({
            url: url,
            method: "POST",
            data: JSON.stringify({ 
                final_year_review_id:final_year_review_id,
                hr_assessment:hr_assessment,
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