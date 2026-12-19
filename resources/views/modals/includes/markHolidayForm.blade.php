<style>
    @media (min-width: 576px){
    .modal-dialog {
        max-width: 700px;
    }
    }
</style>
<div class="modal mymodal fade" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header border-0 p-3">
                <h6 class="modal-title text-dark">
                   Mark Holiday
                </h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <div class="alert alert-danger"  id="error"   style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <div class="modal-body p-3">
                <form id="markHolidayForm" class="">
                    @csrf
                    <div class="card-body p-0">

                        <input type="hidden" class="form-control form-control-sm" id="id" name="id" value="{{Arr::get($holiday, 'id',0)}}" />
                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="title"> <small class="text-danger"> * </small>Title</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="title" name="title" value="{{Arr::get($holiday, 'title')}}" />
                                <small id="titleDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="start_date_time" class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"> * </span> Start Date</label>
                            <div class="col-lg-9">
                                <input id="startDate" name="start_date" class="form-control form-control-sm datetime " type="date"  value="{{$startDateTime }}" placeholder="Start Date" >
                                <small id="startDateDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="end_date_time" class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"> * </span> End Date</label>
                            <div class="col-lg-9">
                                <input id="end_date" name="end_date" class="form-control form-control-sm datetime " type="date"  value="{{$endDateTime}}" placeholder="End Date" >
                                <small id="endDateDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>
                        
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="ajaxsub()">Submit</button>
                <a href="#" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</a>
            </div>
        </div>
    </div>
</div>

<script>
    function ajaxsub() {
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
        url = "{{ route('mark.holiday') }}"; // Change this to the appropriate route name
        formData = new FormData($('#markHolidayForm')[0]);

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
                $('#titleDiv').html('');
                $('#startDateDiv').html('');
                $('#endDateDiv').html('');
                

                if(response.errors)
                {
                    $('#titleDiv').show();
                    $('#titleDiv').append(response.errors.title);
                    $('#startDateDiv').show();
                    $('#startDateDiv').append(response.errors.start_date);
                    $('#endDateDiv').show();
                    $('#endDateDiv').append(response.errors.end_date);
                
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