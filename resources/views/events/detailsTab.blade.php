<div class="container">
    <div class="row">
    <div class="col-lg-6">
            <div class="upload-doc-form py-5">
                @if($eventDocumentCount !== config('constants.max_files'))
                
                    <form id="documentAttach" action="{{ route('event.document.upload') }}" method="post" enctype=multipart/form-data>
                        @csrf
                        <div class="upload-doc-fields">
                            <input type="hidden" value="{{ $event->id }}" name="event_id">
                            <input class="form-control-file form-control-sm p-0 d-none" name="attachment[]" type="file" id="formFileMultiple" multiple />
                            <div class="upload-btn text-left">
                                <button class="btn btn-secondary text-white btn-sm" id="uploadDocs" type="button"  data-bs-toggle="tooltip" data-bs-placement="bottom" title="Supported file formats: (.jpeg, .jpg, .png, .doc, .docx, xlsx, .pdf)"> <i class="fas fa-upload"></i> Upload Your Documents</button>
                                <!-- <small class="d-block" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View Supported file formats: (.jpeg, .jpg, .png, .doc, .docx, xlsx, .pdf)">View Supported file formats</small> -->
                            </div>
                        </div>
                        <div class="form-field-desc text-left mt-3">
                            <small class="d-block"> Upload Relevant Content Here: <strong><span style="color: red">(Maximum {{ config('constants.max_files')}}) </span></strong></small>
                        </div>
                    </form>
                @endif
                <div class="form-field-desc text-left mt-3">
                    <small class="d-block"> *Select the files you would like to share with employees. </small> 
                </div>
            </div>
            <div class="savedFiles">
                    @if($eventDocuments)
                        @foreach($eventDocuments as $eventDocument)
                                <div class="document-boxes"  data-id="{{Arr::get($eventDocument,'id')}}">
                                    <div class="doc-icon">
                                        @if(Helper::isFileExtensionForIcon(Arr::get($eventDocument,'file')))
                                            <img class="" src="{{asset(config('constants.files.filetypes'))}}/{{Helper::isFileExtensionForIcon(Arr::get($eventDocument,'file'))}}" >
                                        @else
                                        <img class="" src="{{asset(config('constants.files.event_documents'))}}/thumbnail/{{Arr::get($eventDocument,'file')}}" >
                                        @endif
                                    </div>
                                    <div class="action-btns">
                                        <a class="downloadFile" data-filepath="{{asset(config('constants.files.event_documents'))}}/{{Arr::get($eventDocument,'file')}}"><i class="fa fa-download"></i></a>
                                        <a class="deleteButton" onclick="return confirm('Do you wish to remove?')" href="{{ route('attachment.delete',Arr::get($eventDocument, 'id'))}}"><i class="fa fa-trash"></i></a>
                                    </div>
                                    <div class="doc-content @if(!empty(Arr::get($eventDocument,'user_visible'))) selected-doc @endif" data-id="{{Arr::get($eventDocument,'id')}}">
                                        <div class="selected-doc-icon text-center">
                                            <i class="fa fa-check fa-4x"></i>
                                        </div>
                                    </div>
                                </div>
                        @endforeach
                    @endif
            </div>     

            <div class="alert alert-danger small"  id="img-error"   style="display:none"></div>
            <div class="alert alert-success small" id="img-success" style="display:none"></div> 
        </div>


        <div class="col-lg-12 mt-4">
            <p> <span>Details:</span> <small>{!! $event->details !!}</small> </p>
        </div>
        
                              
    </div>
</div>

<script>

    $(document).on('click', '.doc-content', function (e) {
        e.preventDefault();
        
        var docId = $(this).attr("data-id");
        // var isSelected = $(this).find(".doc-content").hasClass("selected-doc");
        var isSelected = $(this).hasClass("selected-doc");

        

        // Toggle the 'selected-doc' class
        $(this).toggleClass("selected-doc");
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
        // Update the visibility flag via Ajax
        $.ajax({
        type: "POST",
        url: "{{ route('update.visibility') }}",
        contentType: "JSON", // Set content type to JSON
        data: JSON.stringify({
            fileId: docId,
            isChecked: isSelected ? 0 : 1
        }),
        success: function (response) {
            console.log(response.message);
            toastr.success(response.message);
        },
        error: function (error) {
            console.error("Error updating visibility flag: ", error);
            toastr.error(error.message);
        }
    });
    });


        //downloadFile
        $(document).on('click', '.downloadFile', function (e) {
            e.preventDefault();  //stop the browser from following
    
            var filepath = $(this).attr('data-filepath');
            window.open(filepath , '_blank');
        });

    $(document).ready(function (e) {

        $("#uploadDocs").click(function(){
            $('#formFileMultiple').click();
        });
        

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
        });
    
        var isFileUploadOnly = false;
        $("#formFileMultiple").on("change", function() {
            isFileUploadOnly = true;
            $("#documentAttach").submit();
        });



        
        //$('#portfolioFilesForm').submit(function(e) {
        $('#documentAttach').on('submit',(function(e) {    

            

            if(isFileUploadOnly)
            {
                e.preventDefault();
                $(".loader").addClass("show");

                var formData = new FormData(this);
                let TotalFiles = $('#formFileMultiple')[0].files.length; //Total files
                let files = $('#formFileMultiple')[0];
                for (let i = 0; i < TotalFiles; i++) {
                    formData.append('files' + i, files.files[i]);
                }
                formData.append('TotalFiles', TotalFiles);

                $('#img-error').hide();
                $('#img-error').html('');

                $.ajax({
                    type:'POST',
                    url: "{{route('event.document.upload')}}",//$(this).attr('action'),
                    data: formData,
                    cache:false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success:function(data){
                        console.log(data.errors);
                        $(".loader").show();
                    setTimeout(() => {

                        window.location.reload();
                    }, 1000);
                    if(data.errors){
                        jQuery.each(data.errors, function(key, value){
                        $('#img-error').show();
                        $('#img-error').append('<li>'+value+'</li>');
                    
                    });
                    }else{
                    
                        if(data)
                        {
                            $.each(data, function(i, obj){
                                $(".savedFiles").last().append('<div class="document-boxes" data-id="'+obj.id+'"><div class="doc-icon"><img class="" src="'+obj.display_image_path+'"></div><div class="action-btns"><a class="downloadFile" data-filepath="'+obj.file_path+'"><i class="fa fa-download"></i></a><a class="deleteButton" onclick="return confirm(\'Do you wish to remove?\')" href="'+obj.url+'"><i class="fa fa-trash"></i></a></div><div class="doc-content"  data-id="'+obj.id+'"><div class="selected-doc-icon text-center"><i class="fa fa-check fa-4x"></i></div></div></div>');
                                // $(".savedFiles").last().append('<div class="document-container flex-column"><img class="imgicon" src="'+obj.display_image_path+'" ><div class="button-container"><a class="downloadFile" data-filepath="'+obj.file_path+'"><i class="fa fa-download"></i></a><a onclick="return confirm(\'Do you wish to remove?\')" href="'+obj.url+'"><i style="color: red" class="fa fa-trash"></i></a></div></div>');
                            
                            }); 
                            var documentsCount = $('.doc-icon img').length;
                            if(documentsCount == 10){
                                console.log(documentsCount);
                                $('#documentAttach').hide();
                            }
                        }
                    }
                    
                },
                error: function(data){
                    $(".loader").removeClass("show");
                    $('#img-error').show();
                    $('#img-error').html('Unable to process request. Please refresh the page and try again!!');
                    
                }
                });

                $('#formFileMultiple').val('');

            }else{
                return true;
            }
           
        
 
    }));

    });
</script>