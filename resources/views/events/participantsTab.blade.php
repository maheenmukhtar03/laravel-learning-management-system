<div class="row">
    <div class="col-md-12">
        <div class="bg-light p-4 rounded">
            <div class="d-flex justify-content-between ">

                <div class="filters-forms col-lg-3">
                    <form id="sessionFilterForm">
                        @csrf
                        <div class="form-group row align-items-center d-flex flex-column mb-0">
                            <small for="title" class="col-lg-12 font-weight-normal my-1">Select Session:</small>
                            <div class="col-lg-12 my-1">
                                <select id="sessionFilter" name="selected_session" class="form-control form-control-sm">
                                    @if(!empty($sessions))
                                        <option value="">All Sessions</option>
                                        @foreach($sessions as $session)
                                            @if(!empty($selected_session) && $selected_session == $session->id)
                                                <option value="{{ $session->id }}" selected>{{ $session->name }}</option>
                                            @else
                                                <option value="{{ $session->id }}">{{ $session->name }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                                <button type="submit" class="btn btn-sm btn-secondary my-2">Apply Filter</button>
                            </div>
                        </div>    
                    </form>
                </div>  
                
                <div class="add-records-btns d-flex justify-content-end">
                    <div class="d-flex flex-column">
                        <div class="action-btns">
                            <button onclick="participantAddForm({{ Arr::get($event,'id') }})" type="button"
                                class="bg-transparent btn"><span><i class="fa fa-plus"></i> Add Participants </span></button>
                        </div>
                    </div>
                </div>
                
            </div>
           
            <div class="alert alert-danger"  id="msg-error"   style="display:none"></div>
            <div class="alert alert-success" id="msg-success" style="display:none"></div>
            <div class="selected-participants mt-4">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <td width="20%">Employee Code</td>
                            <td width="20%">Name</td>
                            <td width="20%">Email</td>
                            <td width="20%">Session</td>
                            <td scope="col" width="1%" colspan="1">Actions</td>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($participants) > 0)
                            @foreach ($participants as $participant)
                                <tr>
                                    <td>
                                        {{ $participant->employee_id }}
                                    </td>
                                    <td>
                                        {{ $participant->user_name }}
                                    </td>
                                    <td>
                                        {{ $participant->user_email }}
                                    </td>
                                    <td>
                                        {{ $participant->session_name }}
                                    </td> 
                                    <td>
                                        {{-- {!! Form::open(['method' => 'DELETE','route' => ['participants.destroy', ['event' => $participant->event_id, 'user' => $participant->user_id]],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                                        {!! Form::button('<i class="fa fa-trash"></i>', ['type' => 'submit', 'class' => 'btn btn-danger btn-sm'] )  !!}
                                        {!! Form::close() !!} --}}
                                        <form class="delete-participant-form" data-event-session-id="{{ $participant->event_session_id }}" data-user-id="{{ $participant->user_id }}" action="{{ route('participants.destroy', ['user' => $participant->user_id, 'session' => $participant->event_session_id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm delete-participant-btn bg-transparent p-0"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" align="center">!!No Record Found!!</td>
                            </tr>
                        @endif    
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<div class="d-flex justify-content-center">
    {{ $participants->links() }}
</div>

<script>
    
    function participantAddForm(eventId) {
        var url = '{{ route('participant.form', ':eventId') }}';
        url = url.replace(':eventId', eventId);
        $('#modal_content').html('');

        //console.log(url);
        modalOpenAjax(url)
    }
    // Wait for the document to be ready
    $(document).ready(function() {
    // Listen for the click event on delete buttons
    $('.delete-participant-btn').on('click', function() {
        var form = $(this).closest('.delete-participant-form');
        var eventId = form.data('event-id');
        var eventSessionId = form.data('event-session-id');
        var userId = form.data('user-id');

        // Ask for confirmation
        var confirmDelete = confirm('Are you sure you want to delete this user?');

        if (confirmDelete) {
            // Send an AJAX request
            $.ajax({
                url: '/participants/'  + eventSessionId + '/' + userId,
                type: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function(result) {
                    // Remove the row from the table
                    form.closest('tr').remove();
                    if (result.status) {
                        $('#msg-error').show(); 
                        $("#msgerror").html(result.message);
                        $(".loader").show();
                        setTimeout(() => {
                            $('#msg-error').hide();
                            $("#msg-error").html(''); 
                            window.location.reload();                           
                        }, 1000);
                    } else {
                        $('#msg-success').show();
                        $("#msg-success").html(result.message);
                        $(".loader").show();
                        setTimeout(() => {
                            $('#msg-success').hide();
                            $("#msg-success").html(result.message); 
                            window.location.reload();                       
                        }, 1000);
                    }
                },
                error: function(error) {
                    console.error('Error deleting participant:', error);
                }
            });
        }
    });
});


</script>