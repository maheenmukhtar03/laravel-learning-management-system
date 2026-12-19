<link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet">

<link href="{{ asset('assets/css/select2-bootstrap4.min.css') }}" rel="stylesheet">

<style>
    @media (min-width: 576px){
    .modal-dialog {
        max-width: 1000px;
    }
    }
</style>
<div class="modal mymodal fade" tabindex="-1" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true" id="myModal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0 p-3">
                <h6 class="modal-title text-dark">Add Participants</h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="alert alert-danger" id="error" style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <!-- In your Blade template -->


            <div class="modal-body">
                <form id="addparticipant">
                    @csrf
                    <input type="hidden" name="event_id" id="event_id" value="{{ $eventId }}">

                
                        <div class="row mb-3">
                        <select name="event_session_id" id="event_session_id" class="form-control">
                            <option value="">Choose Session</option>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->id }}">
                                    {{ $session->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="eventSessionDiv" class="text-danger" style="display:none"></div>
                    </div>
                    {{-- <div class="row mb-3">
                        <select id="departments" class="form-control">
                            <option value="">Choose Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->name }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div>Date of Joining</div>
                    <div class="row mb-3">
                        <input type="date" class="form-control form-control-sm" id="from" name="from" placeholder="From">
                    </div>
                    <div class="row mb-3">
                        <input type="date" class="form-control form-control-sm" id="to" name="to" placeholder="To">
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <select class="form-control tokenizationSelect2" multiple="true" id="participants"
                                name="participants[]"></select>
                        </div>
                        <div id="participantsDiv" class="text-danger" style="display:none"></div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" onclick="addParticipant()">Submit</button>
                <a href="#" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</a>
            </div>
            
        </div>
    </div>
</div>



<script>
    var selectedParticipants = [];
    var selectedSessionName = '';
    var selectedSessionId = '';
    var length = 3;

    
    $(document).ready(function() {
    // $("#departments, #from, #to").on('change', function() {
    //     if ($('#departments').val() || $('#from').val() || $('#to').val()) 
    //     {
    //         length = 0;
    //     }
    //     else
    //     {   
    //         length = 3;
    //     }   
    //     // Destroy the existing select2 instance
    //     $(".tokenizationSelect2").select2('destroy');
            
    //         // Reinitialize select2 with updated options
    //         initializeSelect2();
        
    // });

    // Initial select2 initialization
    initializeSelect2();
});
        
        
    
        // var selectedDepartmentCode= $('#departments').val();
        function initializeSelect2() {
        $(".tokenizationSelect2").select2({
            tokenSeparators: [','],
            minimumInputLength: length,
            placeholder: "Enter name, email or employee code...",
            ajax: {
                url: function (params) {
                return "{{ route('users.search') }}?from=" + $('#from').val()+"&to=" + $('#to').val() + "&term=" + params.term;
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
                            if (item.title_id) {
                                text += ' (' + item.title_id + ')';
                            }

                            return {
                                text: text,
                                id: item.id,
                                email: item.email,
                                username: item.name,
                                personnel_code: item.employee_id,
                                title_id: item.title_id,
                            };
                        })
                    };
                },
                cache: true
            }
        });
    } 

    function addParticipant() {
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
    $(".loader").show();
    var formData = new FormData($('#addparticipant')[0]);
    var eventSessionId = $('#event_session_id').val();

    var select2Objects = $('#participants').select2('data');

    var employeeData = {};

    $.each(select2Objects, function (key, ObjectData) 
    {
        employeeData[ObjectData.id] = 
        {
            'email': ObjectData.email,
            'username':ObjectData.username
        };
    });
     
    var employeesDataObject = JSON.stringify(employeeData);//Object.assign({}, employeeData);

    formData.append('event_session_id', eventSessionId);
    formData.append('employeesDataObject', employeesDataObject);


   

    // If a session is selected, proceed with the form submission

    $.ajax({
        url: "{{ route('participant.perform') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $("#success").hide();
            $('#error').hide();
            $("#success").html('');
            $('#error').html('');
            $('#participantsDiv').html('');
            $('#eventSessionDiv').html('');

            if (response.errors) {
                $('#eventSessionDiv').show();
                $('#eventSessionDiv').html(response.errors.event_session_id);

                $('#participantsDiv').show();
                $('#participantsDiv').html(response.errors.participants);
                $(".loader").hide();

            } else if (response.status) 
            {
                toastr.success(response.message);
                        
                setTimeout(() => {
                    
                    window.location.reload();
                }, 3000);

            } else {
               
                toastr.error(response.message);
                setTimeout(() => {
                    $(".loader").hide();
                }, 3000);
            }
        },
        error: function(xhr) {
            $(".loader").hide();
            console.error(xhr.responseText);
            // Handle error response
            // alert("An error occurred while adding the event.");
        }
    });
    
}

</script>

