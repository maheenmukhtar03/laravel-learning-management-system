<div class="modal mymodal fade" tabindex="-1" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true" id="myModal">
    <div class="modal-dialog modal-dialog-centered" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-dark">Edit Training Session</h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert alert-danger"  id="error"   style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <div class="modal-body">
                <form id="updatesessionform">
                    @csrf
                    <div class="card-body p-0">
                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="name">Session name <span class="text-danger"> * </span></label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control form-control-sm" id="name" name="name" value = "@if(old('name')){{old('name')}}@elseif(empty(old('name')) && old('_token')) {{''}}@else{{Arr::get($session,'name')}}@endif "/>
                                <small id="nameDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4" for="trainer">Trainer <span class="text-danger"> * </span></label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control form-control-sm" id="trainer" name="trainer" value = "@if(old('trainer')){{old('trainer')}}@elseif(empty(old('trainer')) && old('_token')) {{''}}@else{{Arr::get($session,'trainer')}}@endif "/>
                                <small id="trainerDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="location"  class="text-dark font-weight-normal mb-0 col-lg-4"><span class="text-danger"></span>Zoom Meeting</label>
                            <div class="col-lg-1">
                            <input type="checkbox" class="form-control form-control-sm" id="zoom_meeting" name="zoom_meeting" value="1" @if(!empty(Arr::get($session,'zoom_meeting_id'))) checked=checked @endif/>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="updateSession()">Submit</button>
                <a href="#" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</a>
            </div>
            </div>
        </div>
    </div>
</div>


<script>

    function updateSession() {
        $(".loader").show();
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
            var formData;
            var url;
            url = "{{ route('session.updateSession', ['sessionId' => Arr::get($session,'id')]) }}"; // Change this to the appropriate route name
            formData = new FormData($('#updatesessionform')[0]);
            $.ajax({
                url: url,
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

                    // Handle success response
                    $('#nameDiv').html('');
                    $('#trainerDiv').html('');

                    if(response.errors)
                    {
                        $('#nameDiv').show();
                        $('#nameDiv').append(response.errors.name);
                        $('#trainerDiv').show();
                        $('#trainerDiv').append(response.errors.trainer);
                        $(".loader").hide();

                    }
                    else if (response.status) {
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
</script>