@extends('layouts.master')
@section('head')
    <title>Example formBuilder</title>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="200" class="form-control" />
            <small id="nameDiv" class="text-danger" style="display:none" ></small>
            <div id="fb-editor"></div>
            <small id="formDiv" class="text-danger" style="display:none" ></small>
        </div>
    </div>

    <script src="{{ URL::asset('assets/form-builder/form-jquery-ui.min.js') }}"></script>
    <script src="{{ URL::asset('assets/form-builder/form-builder.min.js') }}"></script>
    <script>
        jQuery(function($) {
            $(document.getElementById('fb-editor')).formBuilder({
                onSave: function(evt, formData) {
                    console.log(formData);
                    saveForm(formData);
                },
            });
        });

        function saveForm(formData) {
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
            
            $.ajax({
                type: 'post',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token')
                },
                url: '{{ route("save.form.builder") }}',
                data: {
                    'form': formData,
                    'name': $("#name").val(),
                    "_token": "{{ csrf_token() }}",
                },
                success: function(response) 
                {
                    $("#success").hide();
                    $('#error').hide();
                    $("#success").html('');
                    $('#error').html('');
                    $('#nameDiv').html('');
                    $('#formDiv').html('');

                    if(response.errors)
                    {
                        $('#nameDiv').show();
                        $('#nameDiv').append(response.errors.name);
                        $('#formDiv').show();
                        $('#formDiv').append(response.errors.form);
                        $(".loader").hide();
                    }
                    else if (response.status) 
                    {
                        toastr.success(response.message);
                        
                        setTimeout(() => {
                            
                            location.href = '{{route("form.builder")}}';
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
@endsection