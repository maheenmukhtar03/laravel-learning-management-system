@extends('layouts.master')
@section('title', 'Feedback')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Feedback Questions</h4>
        <small class="d-block">*Select the feedback questions for employees. </small> 
    </div>
    <div class="filters-forms col-lg-4 ml-auto" style="border: 2px solid #45a049; border-radius: 5px; padding: 10px; display: inline-block; background-color: #ecf0f1;">
        <small class="d-block">* These answers have been selected for feedback </small> 
        @if(!empty($answers))
            @foreach($answers as $answer)
                <div>
                    {{ Arr::get($answer, 'answer') }}<br>
                </div>
            @endforeach
        @endif
    </div>
</div>
<div class="bg-light p-4 rounded">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col" width="0.1%"><small>Employee Display*</small></th>
                <th scope="col" width="20%">Questions</th>
                <th scope="col" width="1%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($feedback_question_count))
            <tr>
                <td colspan="3"><input type="checkbox" id="selectAll"><small> Select All</small></td>
            </tr>
                @foreach($questions as $question)
                <tr>
                    <td><input type="checkbox" name="visibilityCheckbox[]" class="visibilityCheckbox" data-questionid="{{ Arr::get($question, 'id') }}" {{ Arr::get($question, 'employee_display') == 1 ? 'checked="checked"' : '' }}></td>
                    <td>{{ Arr::get($question,'question') }}</td>
                    <td>
                        <form class="delete-question-form btn-group"
                        data-question-id="{{ Arr::get($question, 'id') }}"
                        action="{{ route('question.destroy', ['questionId' => Arr::get($question, 'id')]) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <i class="fas fa-trash-alt delete-question-btn cursor-pointer"></i>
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
    @if($feedback_question_count < config('constants.max_questions'))
        <form id="feedbackQuestionForm">
            <div class="row multi-field question-cell add-question">
                <div class="col-sm-11">
                    <input type="text" class="form-control form-control-sm" placeholder="Question" maxlength="200" id="" name="question[]" value="" autocomplete="off">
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
                <button type="submit" class="btn btn-secondary text-white btn-sm">Save Questions</button>
            </div>
        </form>
    @endif
</div>
<div class="d-flex">
    {!! $questions->links() !!}
</div>

@php
    $existingQuestionsCount = $feedback_question_count;
    $maxQuestions = config('constants.max_questions');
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

var existingQuestionsCount = {{ $existingQuestionsCount }};
var maxQuestions           = {{ $maxQuestions }};

$(document).on('click', '.add-field', function () {
    var maxFields = maxQuestions - existingQuestionsCount;
    var currentFields = $(".add-question").length;

    if (currentFields < maxFields) {
        var html = $(".add-question").first().clone();
        $(html).find('input').val('').focus();
        $(html).find(".plusDiv").remove();
        $(html).find(".minusDiv").show();

        $(".add-question").last().after(html);

        // Check if the maximum limit is reached and hide the "+ button"
        if ($(".add-question").length >= maxFields) {
            $(".add-field").hide();
        }
    } else {
        alert("You can't add more than " + maxQuestions + " questions.");
    }
});

$(document).on('click', '.remove-field', function () {
    $(this).closest('.add-question').remove();

    // Show the "+ button" after removing a field
    $(".add-field").show();
});

    // Submit form and make AJAX call
    $("#feedbackQuestionForm").on("submit", function(event) {
        event.preventDefault();

        var questions = [];
        $("input[name='question[]']").each(function() {
            var question = $(this).val().trim();
            if (question !== "") {
                questions.push(question);
            }
        });

        if (questions.length > 0) {
            // Make AJAX call
            $.ajax({
                url: "{{ route('insert.question') }}",
                type: "POST",
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { questions: questions },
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
        var selectedQuestionIds = [];

        // Update the checked status of all checkboxes with class "checkbox-item"
        $('.visibilityCheckbox').prop('checked', isChecked);

        // Trigger the ajax call for each checkbox
        $('.visibilityCheckbox').each(function() {
            var questionId = $(this).data('questionid');
            selectedQuestionIds.push(questionId);
        });
        performAjaxCall(selectedQuestionIds, isChecked);
    });

    
    // Event handler for individual checkboxes
    $('.visibilityCheckbox').change(function() {
        var selectedQuestionIds = [];
        var questionId = $(this).data('questionid');
        selectedQuestionIds.push(questionId);
        var isChecked = $(this).prop('checked') ? 1 : 0;
        performAjaxCall(selectedQuestionIds, isChecked);
    });


    function performAjaxCall(selectedQuestionIds, isChecked) {
        $.ajax({
            url: '{{ route('question.display') }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                selectedQuestionIds: selectedQuestionIds,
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
        $('.delete-question-btn').on('click', function() {
            var form = $(this).closest('.delete-question-form');

            // Ask for confirmation
            var confirmDelete = confirm('Are you sure you want to delete this question?');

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
