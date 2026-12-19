@extends('layouts.master')

@section('title', 'Add Participants')

@section('content')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        .container {
            margin: 20px;
        }

        .department-container {
            display: flex;
        }

        .department {
            flex: 1;
            min-height: 200px;
            border: 1px solid #ccc;
            margin: 10px;
            padding: 10px;
            display: none;
            /* Initially hide all departments */
        }

        .participant {
            background-color: #f0f0f0;
            padding: 5px;
            margin: 5px;
            cursor: move;
        }

        #selectedParticipantsList {
            border: 1px solid #ccc;
            min-height: 100px;
            padding: 10px;
            margin-top: 20px;
        }

        #selectedParticipantsList li {
            list-style-type: none;
            margin: 5px;
            padding: 5px;
            background-color: #dff0d8;
        }
    </style>

    <div class="container">
        <form id="addParticipantsDrag">
            @csrf
            <h2>Add Participants</h2>
            <input type="hidden" name="event_id" id="event_id" value="{{ $eventId }}">

            <div>
                <label for="departmentSelect">Select Department:</label>
                <select id="departmentSelect" class="form-control" onchange="changeDepartment()">
                    <option value="">Choose Department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->code }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="department-container">
                @foreach ($departments as $department)
                    <div id="{{ $department->code }}" class="department">
                        <h3>{{ $department->name }} Participants</h3>
                        @foreach ($users as $user)
                            @if ($user->department_code == $department->code)
                                <div class="participant" data-department="{{ $department->code }}">{{ $user->employee_id }}
                                    {{ $user->name }}
                                    @if (!empty($user->email))
                                        ({{ $user->email }})
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div>
                <label for="event_session_id">Select Session:</label>
                <select id="event_session_id" class="form-control">
                    <option value="">Choose Session</option>
                    @foreach ($sessions as $session)
                        <option value="{{ $session->id }}">{{ $session->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="selectedParticipantsList" class="mt-4">
                <h3>Selected Participants</h3>
                <ul id="selectedParticipants"></ul>
            </div>

            <button class="btn btn-primary mt-4" onclick="submitParticipants()">Add Participants</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        function changeDepartment() {
            var selectedDepartment = $('#departmentSelect').val();
            $('.department').hide();
            $('#' + selectedDepartment).show();
        }

        // function updateSelectAllCheckbox(department) {
        //     var allParticipants = $('#' + department + ' .participant');
        //     var selectedParticipants = $("#selectedParticipantsList li[data-department='" + department + "']");

        //     // Update the "Select All" checkbox state
        //     $('.select-all-participants[data-department="' + department + '"]').prop(
        //         'checked',
        //         allParticipants.length === selectedParticipants.length
        //     );
        // }

        $(function() {
            $(".participant").draggable({
                helper: "clone",
                cursor: "move",
                zIndex: 1000
            });

            $("#selectedParticipantsList").droppable({
                accept: ".participant",
                drop: function(event, ui) {
                    var participant = $(ui.draggable);
                    participant.hide();

                    // Remove the selected participant from the available participants
                    var department = participant.data("department");
                    var participantName = participant.text();

                    // Add the selected participant to the list with a remove button
                    $("#selectedParticipants").append("<li data-department='" + department + "'>" +
                        participantName + " (" + getDepartmentName(department) +
                        ") <span class='removeParticipant' onclick='removeParticipant(this)'>x</span></li>"
                    );
                }
            });

            // Remove the participant from the selected list when clicking the remove button
            $("#selectedParticipantsList").on("click", ".removeParticipant", function() {
                var listItem = $(this).parent(); // Get the parent li element
                var department = listItem.data("department");
                var participantName = listItem.text().trim().split(" ")[0];

                // Show only the clicked participant in the department box
                $('#' + department + ' .participant:contains("' + participantName + '")').filter(
                    function() {
                        return $(this).text().trim() === participantName;
                    }).show();

                // Remove only the clicked participant from the selected list
                listItem.remove();

                // Check if there are still participants in the selected list for this department
                if ($("#selectedParticipantsList li[data-department='" + department + "']").length === 0) {
                    // If no participants left in the selected list, show all participants in the department box
                    $('#' + department + ' .participant').show();
                }
            });
        });

        function getDepartmentName(departmentCode) {
            return $('#departmentSelect option[value="' + departmentCode + '"]').text();
        }

        function removeParticipant(element) {
    var listItem = $(element).parent(); // Get the parent li element
    var department = listItem.data("department");
    var participantDetails = listItem.text().trim().split(" "); // Split the text to get details
    var personnelNumber = participantDetails[0];
    var participantName = participantDetails[1]; // Join the rest as the name
    var participantEmail = participantDetails[2];
    // Remove only the clicked participant from the selected list
    listItem.remove();

    // Check if there are still participants in the selected list for this department
    if ($("#selectedParticipantsList li[data-department='" + department + "']").length === 0) {
        // If no participants left in the selected list, show all participants in the department box
        $('#' + department + ' .participant').show();
    }

    // Append the removed participant to the department box with original details
    var newParticipant = $("<div class='participant' data-department='" + department + "'>" +
        personnelNumber + " " + participantName + "</div>");

    // Check if the participant with the same personnelNumber is already present in the department box
    var existingParticipant = $('#' + department + ' .participant:contains("' + personnelNumber + '")');
    if (existingParticipant.length === 0) {
        // If the participant is not present, add it to the department box
        $('#' + department).append(newParticipant);
    } else {
        // If the participant is already present, update its visibility
        existingParticipant.show();
    }

    // Make the newly added participant draggable
    makeParticipantDraggable(newParticipant);
}

    function makeParticipantDraggable(element) {
        element.draggable({
            helper: "clone",
            cursor: "move",
            zIndex: 1000
        });
    }

    function submitParticipants() {
        console.log("Submitting participants...");
        toastr.options = {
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

        var formData = new FormData(document.getElementById('addParticipantsDrag'));
        console.log("formdata:"+formData);
        var selectedParticipants = $("#selectedParticipants li").map(function () {
            return $(this).text();
        }).get();
        console.log("participants:"+selectedParticipants);
        var eventSessionId = $("#event_session_id").val();
        console.log("eventSessionId:"+eventSessionId);
        var employeeData = {};

        $.each(selectedParticipants, function (key, ObjectData) {
            employeeData[ObjectData.id] = {
                'email': ObjectData.email,
                'username': ObjectData.username
            };
        });
        console.log("employeeData:"+employeeData)
        var employeesDataObject = JSON.stringify(employeeData);
        console.log("employeesDataObject:"+employeesDataObject)
        formData.append('event_session_id', eventSessionId);
        formData.append('employeesDataObject', employeesDataObject);

        // Make an AJAX request to submit the participants
        $.ajax({
            url: "{{ route('participant.perform') }}", // Replace with the correct route
            type: "POST",
            data: formData,
            processData: false,  // Don't process the data
            contentType: false,  // Don't set content type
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
@endsection