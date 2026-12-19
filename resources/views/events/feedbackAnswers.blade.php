@extends('layouts.master')
@section('title', 'Feedback Answers')

@section('content')


<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Feedback Answers</h4>
        <small class="d-block">*Select the feedback answers for employees. </small> 
    </div>
</div>
<div class="bg-light p-4 rounded">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col" width="0.1%"><small>Employee Display*</small></th>
                <th scope="col" width="20%">Answers</th>
                <th scope="col" width="1%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty(count($answers)))
            <tr>
                <td colspan="3"><input type="checkbox" id="selectAll"><small> Select All</small></td>
            </tr>
                @foreach($answers as $answer)
                <tr>
                    <td><input type="checkbox" name="visibilityCheckbox[]" class="visibilityCheckbox" data-answerid="{{ Arr::get($answer, 'id') }}" {{ Arr::get($answer, 'employee_display') == 1 ? 'checked="checked"' : '' }}></td>
                    <td>{{ Arr::get($answer,'answer') }}</td>
                    <td>
                        <form class="delete-answer-form btn-group"
                        data-answer-id="{{ Arr::get($answer, 'id') }}"
                        action="{{ route('answer.destroy', ['answerId' => Arr::get($answer, 'id')]) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <i class="fas fa-trash-alt delete-answer-btn cursor-pointer"></i>
                        </form>
                    </td>
                </tr>
                @endforeach
            @else
            <tr>
                <td class="td-feedback" colspan="3" style="text-align: center">!! Add Questions !!</td>
            </tr>
            @endif
        </tbody>
    </table>    
    <br>
    @if($feedback_answer_count < config('constants.max_answers'))
        <form id="feedbackAnswerForm">
            <div class="row multi-field answer-cell add-answer">
                <div class="col-sm-11">
                    <input type="text" class="form-control form-control-sm" placeholder="Answer" maxlength="200" id="" name="answer[]" value="" autocomplete="off">
                </div>
                <div class="col-sm-1 plusDiv" id="plusDiv">
                    <button class="btn btn-small btn-secondary add-field" type="button" style="padding: 1px 6px;">
                        <img src="{{asset('assets/images/icons/buttons/plus.png')}}" >
                    </button>
                </div>    
                <div class="col-sm-1 minusDiv" style="display:none" id="minusDiv">
                    <button class="btn btn-small btn-secondary remove-field" type="button" style="padding: 1px 6px;">
                        <img src="{{asset('assets/images/icons/buttons/minus.jpg')}}" >
                    </button>
                </div>
            </div>
            <div class="upload-btn text-right">
                <button type="submit" class="btn btn-secondary text-white btn-sm">Save Answers</button>
            </div>
        </form>
    @endif
</div>
<div class="d-flex">
    {!! $answers->links() !!}
</div>

@php
    $existingAnswersCount = $feedback_answer_count;
    $maxAnswers = config('constants.max_answers');
@endphp

<script>

toastr.options = {
    "closeButton": true,   
    "timeOut": "1000",     
    "extendedTimeOut": "1000", 
    "progressBar": true,   
    "positionClass": "toast-top-right", 
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};

var existingAnswersCount = {{ $existingAnswersCount }};
var maxAnswers           = {{ $maxAnswers }};

$(document).on('click', '.add-field', function () {
    var maxFields = maxAnswers - existingAnswersCount;
    var currentFields = $(".add-answer").length;

    if (currentFields < maxFields) {
        var html = $(".add-answer").first().clone();
        $(html).find('input').val('').focus();
        $(html).find(".plusDiv").remove();
        $(html).find(".minusDiv").show();

        $(".add-answer").last().after(html);

        // Check if the maximum limit is reached and hide the "+ button"
        if ($(".add-answer").length >= maxFields) {
            $(".add-field").hide();
        }
    } else {
        alert("You can't add more than " + maxAnswers + " answers.");
    }
});

$(document).on('click', '.remove-field', function () {
    $(this).closest('.add-answer').remove();

    // Show the "+ button" after removing a field
    $(".add-field").show();
});

    // Submit form and make AJAX call
    $("#feedbackAnswerForm").on("submit", function(event) {
        event.preventDefault();

        var answers = [];
        $("input[name='answer[]']").each(function() {
            var answer = $(this).val().trim();
            if (answer !== "") {
                answers.push(answer);
            }
        });

        if (answers.length > 0) {
            // Make AJAX call
            $.ajax({
                url: "{{ route('insert.answer') }}",
                type: "POST",
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { answers: answers },
                success: function(response) {
                    // Handle success
                    $('.loader').show();
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                },
                error: function(error) {
                    // Handle error
                    console.log(error);
                }
            });
        }
    });
  
$(document).ready(function() {

    $(document).ready(function () {
    var selectAllCheckbox = $('#selectAll');

    // Event handler for individual checkboxes
    $('.visibilityCheckbox').change(function () {
        updateSelectAllCheckboxState();
    });

    // Check the state of the "Select All" checkbox on page load
    updateSelectAllCheckboxState();

    // Updated "Select All" checkbox handler
    selectAllCheckbox.change(function () {
        var isChecked = $(this).prop('checked');

        // Update the checked status of all checkboxes with class "visibilityCheckbox"
        $('.visibilityCheckbox').prop('checked', isChecked);

        // Update the "Select All" checkbox state based on individual checkboxes
        updateSelectAllCheckboxState();
    });

    // Function to update the "Select All" checkbox state based on individual checkboxes
    function updateSelectAllCheckboxState() {
        var allCheckboxesAreSelected = $('.visibilityCheckbox:not(:checked)').length === 0;

        // Update the checked status of "Select All" checkbox
        selectAllCheckbox.prop('checked', allCheckboxesAreSelected);
    }
});


    // Event handler for the "Select All" checkbox
    $('#selectAll').change(function() {
        // Get the checked status of the "Select All" checkbox
        var isChecked = $(this).prop('checked') ? 1 : 0;

        // Create an array to store answerIds
        var selectedAnswerIds = [];

        // Update the checked status of all checkboxes with class "checkbox-item"
        $('.visibilityCheckbox').prop('checked', isChecked);

        // Trigger the ajax call for each checkbox
        $('.visibilityCheckbox').each(function() {
            var answerId = $(this).data('answerid');
            selectedAnswerIds.push(answerId);
        });
        performAjaxCall(selectedAnswerIds, isChecked);
    });

    
    // Event handler for individual checkboxes
    $('.visibilityCheckbox').change(function() {
        var selectedAnswerIds = [];
        var answerId = $(this).data('answerid');
        selectedAnswerIds.push(answerId);
        var isChecked = $(this).prop('checked') ? 1 : 0;
        performAjaxCall(selectedAnswerIds, isChecked);
    });


    function performAjaxCall(selectedAnswerIds, isChecked) {
        $.ajax({
            url: '{{ route('answer.display') }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                selectedAnswerIds: selectedAnswerIds,
                isChecked: isChecked
            },
            success: function(response) {
                // Handle success response if needed
                toastr.success(response.message);
            },
            error: function(error) {
                // Handle error if needed
                toastr.error(error.message);
            },
            
        });
    }
});

$(document).ready(function() {
        // Listen for the click event on delete day buttons
        $('.delete-answer-btn').on('click', function() {
            var form = $(this).closest('.delete-answer-form');

            // Ask for confirmation
            var confirmDelete = confirm('Are you sure you want to delete this answer?');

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


</script>
@endsection