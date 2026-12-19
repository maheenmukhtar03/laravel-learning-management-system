@extends('layouts.master')
@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Add Goals</h4>
        </div>
    </div>
</div>
<form id="addGoalsForm" class="container mt-4">
    <!-- Goals -->
    <input type="text" hidden id="goal_objective_id" value="{{ $goalObjectiveId }}"/>
    <div class="form-group row mb-3">
        <label class="col-sm-2 col-form-label">Goals</label>
        <div class="col-sm-10 multi-field">
            <div class="row task-cell add-task mb-2">
                <div class="col-sm-11">
                    <label for="goal_title" class="form-label">Goal Title</label>
                    <input type="text" id="goal_title" class="form-control form-control-sm" placeholder="Goal Title" maxlength="200" name="goal_title[]" autocomplete="off" />
                    
                    <div class="mt-2"></div>
                    
                    <label for="goal_type" class="form-label">Goal Type</label>
                    <select id="goal_type" class="form-control form-control-sm" name="goal_type[]">
                        <option value="">Select Goal Type</option>
                        @foreach (config('constants.goal_type') as $key => $value)                         
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                    
                    <div class="mt-2"></div>
                    
                    <label for="goal_weightage">Goal Weightage</label>
                    <select id="goal_weightage" class="form-control form-control-sm" name="goal_weightage[]">
                        @php $start = 5; $end = 100; @endphp
                        <option value="">Select Goal Weightage</option>
                        @for ($i = $start; $i <= $end; $i += 5)
                            <option value="{{ $i }}" {{ old('percentage') == $i ? 'selected' : '' }}>{{ $i }}%</option>
                        @endfor
                    </select>
                    
                    <div class="mt-2"></div>
                    
                    <label for="details" class="form-label">KPIs/Success Criteria</label>
                    <textarea id="details" class="form-control details" name="details[]"></textarea>
                </div>
                <div class="col-sm-1 plusDiv" id="plusDiv">
                    <button class="btn btn-small btn-secondary add-field" type="button" style="padding: 1px 6px;">
                        <img src="{{ asset('assets/images/icons/buttons/plus.png') }}">
                    </button>
                </div>
                <div class="col-sm-1 minusDiv" style="display:none" id="minusDiv">
                    <button class="btn btn-small btn-secondary remove-field" type="button" style="padding: 1px 6px;">
                        <img src="{{ asset('assets/images/icons/buttons/minus.jpg') }}">
                    </button>
                </div>
            </div>
        </div>
    </div>
    

    <!-- Submit Button -->
    <div class="form-group row">
        <div class="col-sm-12 text-right">
            <button type="submit" class="btn btn-primary">Add Goals</button>
        </div>
    </div>
</form>

<script>
    $(document).on('click', '.add-field', function () {
    // var maxFields = maxQuestions - existingQuestionsCount;
    // var currentFields = $(".add-goal").length;

    // if (currentFields < maxFields) {


        var html = $(".add-task").first().clone();
        //remove summernote object 
        $(html).find('.note-editor').remove();
        $(html).find('input').val('').focus();
        $(html).find(".plusDiv").remove();
        $(html).find(".minusDiv").show();
        // Destroy Summernote in the cloned element (if it exists)
        // Reinitialize Summernote for the cloned element
        $(html).find('.details').summernote({
            height:300
        });

        // Destroy Summernote in the cloned element (if it exists)
        $(html).find('.details').summernote('reset');
        
        $(".add-task").last().after(html);

        // Check if the maximum limit is reached and hide the "+ button"
    //     if ($(".add-goal").length >= maxFields) {
    //         $(".add-field").hide();
    //     }
    // } else {
    //     alert("You can't add more than " + maxQuestions + " questions.");
    // }
});

$(document).on('click', '.remove-field', function () {
    $(this).closest('.add-task').remove();

    // Show the "+ button" after removing a field
    $(".add-field").show();
});

    // Submit form and make AJAX call
    $("#addGoalsForm").on("submit", function(event) {
        event.preventDefault();
        
        var goal_objective_id   = $("#goal_objective_id").val().trim();
        var goalTitle           = [];
        var goalType            = [];
        var goalWeightage       = [];
        var goalDetails         = [];
        
        $("input[name='goal_title[]']").each(function() {
            var goal_title = $(this).val().trim();
            if (goal_title !== "") {
                goalTitle.push(goal_title);
            }
        });
        $("select[name='goal_type[]']").each(function() {
            var goal_type = $(this).val().trim();
            if (goal_type !== "") {
                goalType.push(goal_type);
            }
        });
        $("select[name='goal_weightage[]']").each(function() {
            var goal_weightage = $(this).val().trim();
            if (goal_weightage !== "") {
                goalWeightage.push(goal_weightage);
            }
        });
        $("textarea.details").each(function() {
            var details = $(this).val().trim();
            if (details !== "") {
                goalDetails.push(details);
            }
        });
        
        if (goalDetails.length > 0) {
            // Make AJAX call
            $.ajax({
                url: "{{ route('goals.set') }}",
                type: "POST",
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { 
                    goal_objective_id:goal_objective_id,
                    goalTitle: goalTitle,
                    goalType: goalType,
                    goalWeightage: goalWeightage,
                    goalDetails: goalDetails,
                },
                success: function(response) {
                    // Handle success
                    $('.loader').show();
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '/goals-edit/'+goal_objective_id;
                    }, 1000);
                },
                error: function(error) {
                    $('.loader').show();
                    toastr.error(response.message);
                    setTimeout(() => {
                        window.location.href = '/goals-edit/'+goal_objective_id;
                    }, 1000);
                }
            });
        }
        else
        {
            $('.loader').show();
                    toastr.error("Please write a goal to add.");
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
        }
    });
    $(document).ready(function() {
        // Listen for the click event on delete day buttons
        $('.delete-goal-btn').on('click', function() {
            var form = $(this).closest('.delete-goal-form');

            // Ask for confirmation
            var confirmDelete = confirm('Are you sure you want to delete this goal?');

            if (confirmDelete) {
                // Send an AJAX request
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST', // Use POST to handle the _method: 'DELETE' in Laravel
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr(
                        'content'), // Use the CSRF token
                    },
                    success: function(result) {
                        $('.loader').show();
                        toastr.success(result.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(error)
                    {
                        console.log("Error");
                    }
                });
            }
        });
});


$( document ).ready(function() {
    
    $('.details').summernote({

    height:300,

    });
});
</script>
@endsection