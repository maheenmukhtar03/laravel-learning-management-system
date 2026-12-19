<div class="container-feedback">
    @if(!empty(count($questions)))
        <form id="feedbackForm">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <table class="table-feedback">
                <thead>
                    <tr>
                        <th class="th-feedback">Questions</th>
                        @foreach($answers as $answer)
                            <th class="th-feedback">{{ Arr::get($answer, 'answer') }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                        @foreach($questions as $question)
                            <tr>
                                <td class="question-cell td-feedback">
                                    {{ Arr::get($question,'question') }}
                                    <div><small class="text-danger questionError" style="display:none" id="question-{{Arr::get($question,'id')}}"></small></div>
                                </td>
                                @foreach($answers as $answer)
                                    <td class="td-feedback" style="width: 8px">
                                        <input type="radio" name="question[{{ Arr::get($question,'id') }}]" value="{{ Arr::get($answer,'id') }}">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                </tbody>
            </table>    
            <button type="submit" class="submit-button-feedback">Submit Evaluation</button>
        </form>
    @else
        <h5 style="text-align: center">Feedback is not available for this training yet. Kindly ask your trainer for further queries.</h5>
    @endif
</div>

<script>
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
                    
    $(document).ready(function() {
        $('#feedbackForm').submit(function(e) {
            e.preventDefault(); // Prevent the form from submitting traditionally

            $.ajax({
                type: 'POST',
                url: "{{ route('submit.feedback') }}",
                data: $(this).serialize(), // Serialize the form data
                success: function(response) {

                    $(".questionError").hide();
                    if(response.errors)
                    {
                        $.each( response.errors, function( key, value ) {
                            //alert( key + ": " + value );
                            key = key.replace(/\./g, '-');
                            $("#"+key).show();
                            $("#"+key).html(value[0]);
                        });
                    }
                    else
                    {
                        $(".loader").show();
                            toastr.success(response.message);
                            setTimeout(() => {
                                window.location.reload();
                        }, 3000);
                    }
                    // Handle the success response (if needed)
                    
                },
                error: function(error) {
                    // Handle the error response (if needed)
                    toastr.error("Feedback could not be submitted! Please try again! ");
                }
            });
        });
    });
</script>
    