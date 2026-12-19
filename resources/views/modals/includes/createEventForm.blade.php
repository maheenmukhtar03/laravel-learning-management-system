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
                    @if ($modalId)
                        {!! config('constants.modal_title.'.$modalId) !!}
                    @endif
                </h6>
                <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <div class="alert alert-danger"  id="error"   style="display:none"></div>
            <div class="alert alert-success" id="success" style="display:none"></div>
            <div class="modal-body p-3">
                <form id="eventform" class="">
                    @csrf
                    <div class="card-body p-0">

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="title"> <small class="text-danger"> * </small>Title</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="title" name="title" />
                                <small id="titleDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="trainer"><span class="text-danger"> * </span>Trainer </label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="trainer" name="trainer"/>
                                <small id="trainerDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-4">Select a Color </label>
                            <div class="color-boxes col-lg-8 text-right">
                                @foreach(config('constants.colors') as $color)
                                <div class="color-box" style="background-color:{{$color}};" data-color="{{$color}}"></div>
                                @endforeach
                                <input type="hidden" id="selectedColor" name="selectedColor" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="start_date_time" class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"> * </span> Start <small class="d-block"> <small> (Date Time)</small></small></label>
                            <div class="col-lg-9">
                                <input id="start_date_time" name="start_date_time" class="form-control form-control-sm datetime " type="text" placeholder="Start Date Time" readonly="true">
                                <small id="start_date_timeDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-12">Duration</label>
                            <div class="form-group mx-auto w-100 col-lg-12 d-flex align-items-center">
                                <div class="input-field">
                                    <input type="text" class="form-control form-control-sm" id="duration_hours" name="duration_hours" />
                                    <small id="duration_hoursDiv" class="text-danger" style="display:none" ></small>
                                </div>
                            <small for="duration_hours" class="text-dark font-weight-normal mb-0 mx-1"><span class="text-danger"> * </span>Hours</small>
                            <div class="input-field">
                                    <input type="text" class="form-control form-control-sm" name="duration_minutes" id="duration_minutes" >
                                    <small id="duration_minutesDiv" class="text-danger" style="display:none" ></small>
                                </div>
                            <small for="duration_minutes" class="text-dark font-weight-normal mb-0 mx-1"><span class="text-danger"> * </span>Minutes</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="location"  class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"> * </span>Location</label>
                            <div class="col-lg-9">
                                {!! Helper::getLocationDropdown() !!}
                                <small id="locationDiv" class="text-danger" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="region"> <small class="text-danger"> * </small>Region</label>
                            <div class="col-lg-9">
                                <select class='form-control form-control-sm' name='region' id='region'>
                                    <option value=''>Choose Region</option>
                                    @foreach (config('constants.regions') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small id="regionDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="type"> <small class="text-danger"> * </small>Type of Session</label>
                            <div class="col-lg-9">
                                <select class='form-control form-control-sm' name='type' id='type'>
                                    <option value=''>Choose Type</option>
                                    @foreach (config('constants.type_of_session') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small id="typeDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="unit"> <small class="text-danger"> * </small>Unit</label>
                            <div class="col-lg-9">
                                <select class='form-control form-control-sm' name='unit' id='unit'>
                                    <option value=''>Choose Unit</option>
                                    @foreach (config('constants.unit_of_session') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small id="unitDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="mode_of_session"> <small class="text-danger"> * </small>Mode Of Session</label>
                            <div class="col-lg-9">
                                <select class='form-control form-control-sm' name='mode_of_session' id='mode_of_session'>
                                    <option value=''>Choose Mode</option>
                                    @foreach (config('constants.mode_of_session') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small id="mode_of_sessionDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="audience"> <small class="text-danger"> * </small>Audience</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="audience" name="audience" />
                                <small id="audienceDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="max_nomination"> <small class="text-danger"> * </small>Max Nomination</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="max_nomination" name="max_nomination" />
                                <small id="max_nominationDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="estimated_budget"> <small class="text-danger"> * </small>Estimated Budget</label>
                            <div class="col-lg-9">
                                <select class='form-control form-control-sm' name='estimated_budget' id='estimated_budget'>
                                    <option value=''>Choose</option>
                                    @foreach (config('constants.estimated_budget') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small id="estimated_budgetDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="text-dark font-weight-normal mb-0 col-lg-3" for="expected_nomination"> <small class="text-danger"> * </small>Expected Nomination</label>
                            <div class="col-lg-9">
                                <input type="text" class="form-control form-control-sm" id="expected_nomination" name="expected_nomination" />
                                <small id="expected_nominationDiv" class="text-danger d-block" style="display:none" ></small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="zoom_meeting"  class="text-dark font-weight-normal mb-0 col-lg-3"><span class="text-danger"></span>Zoom Meeting</label>
                            <div class="col-lg-1">
                                <input type="checkbox" class="form-control form-control-sm" id="zoom_meeting" name="zoom_meeting" value="1"/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="details" class="text-dark font-weight-normal mb-3 col-lg-3"><span class="text-danger"> * </span>Details</label>
                            <div class="col-lg-12">
                                <textarea  class="form-control form-control-sm details" id="summernote" name="details" ></textarea>
                                <small id="detailsDiv" class="text-danger" style="display:none" ></small>
                            </div>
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




<!-- colorpicker -->
<script src="{{ asset('assets/js/color-picker.js')}}"></script>

<script>
    jQuery.datetimepicker.setDateFormatter({
      parseDate: function(date, format) {
        var d = moment(date, format);
        return d.isValid() ? d.toDate() : false;
      },
      formatDate: function(date, format) {
        return moment(date).format(format);
      }
    });
    
    
    //try to use different date format
    $(".datetime").datetimepicker({
      step: 30, //minutes
      format: 'DD-MM-YYYY H:mm',
      formatTime: "H:mm",
      formatDate: "DD/MM/YYYY",
      minDate : 0,
      minTime:0, //default value set
    
      onSelectDate:function (currentDateTime) {
        var d = new Date();
        var todayDate = d.getDate();
    
       var minTime = 0;
        if (currentDateTime.getDate() != todayDate) { 
            minTime = false;
        }
        else{
            $(this).val( d.getDate()+"-"+(d.getMonth()+1)+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes());

        }
        
            this.setOptions({
            minTime:minTime
        });
      },
    
    });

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
        url = "{{ route('event-add') }}"; // Change this to the appropriate route name
        formData = new FormData($('#eventform')[0]);
        var location = $('#location').val();
        formData.append('location', location);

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
                $('#trainerDiv').html('');
                $('#start_date_timeDiv').html('');
                $('#duration_hoursDiv').html('');
                $('#duration_minutesDiv').html('');
                $('#locationDiv').html('');
                $('#regionDiv').html('');
                $('#typeDiv').html('');
                $('#unitDiv').html('');
                $('#mode_of_sessionDiv').html('');
                $('#audienceDiv').html('');
                $('#max_nominationDiv').html('');
                $('#estimated_budgetDiv').html('');
                $('#expected_nominationDiv').html('');
                $('#detailsDiv').html('');


                if(response.errors)
                {
                    $('#titleDiv').show();
                    $('#titleDiv').append(response.errors.title);
                    $('#trainerDiv').show();
                    $('#trainerDiv').append(response.errors.trainer);
                    $('#start_date_timeDiv').show();
                    $('#start_date_timeDiv').append(response.errors.start_date_time);
                    $('#duration_hoursDiv').show();
                    $('#duration_hoursDiv').append(response.errors.duration_hours);
                    $('#duration_minutesDiv').show();
                    $('#duration_minutesDiv').append(response.errors.duration_minutes);
                    $('#locationDiv').show();
                    $('#locationDiv').append(response.errors.location);
                    $('#regionDiv').show();
                    $('#regionDiv').append(response.errors.region);
                    $('#typeDiv').show();
                    $('#typeDiv').append(response.errors.type);
                    $('#unitDiv').show();
                    $('#unitDiv').append(response.errors.unit);
                    $('#mode_of_sessionDiv').show();
                    $('#mode_of_sessionDiv').append(response.errors.mode_of_session);
                    $('#audienceDiv').show();
                    $('#audienceDiv').append(response.errors.audience);
                    $('#max_nominationDiv').show();
                    $('#max_nominationDiv').append(response.errors.max_nomination);
                    $('#estimated_budgetDiv').show();
                    $('#estimated_budgetDiv').append(response.errors.estimated_budget);
                    $('#expected_nominationDiv').show();
                    $('#expected_nominationDiv').append(response.errors.expected_nomination);
                    $('#detailsDiv').show();
                    $('#detailsDiv').append(response.errors.details);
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
<!-- <script src="{{ asset('assets/js/summernote.min.js')}}"></script>
<link href="{{ asset('assets/css/summernote.min.css')}}" rel="stylesheet"> -->
<script>
    $(document).ready(function() {
        $("#summernote").summernote({
        height: 300,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    });
    });
</script>



