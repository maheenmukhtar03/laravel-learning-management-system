@extends('layouts.master')
@section('title', '')
@section('content')

<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>-->

<!--https://learncodeweb.com/jquery/how-to-use-instascan-an-html5-qr-scanner/-->

<style>
    #preview {
        width: 80%;
        height: 500px;
        margin: 0px auto;
        display:block;
    }
</style>
<div class="alert alert-danger"  id="error"   style="display:none"></div>
<div class="alert alert-success" id="success" style="display:none"></div>
<video id="preview"></video>
<script src="{{ asset('assets/js/scanQrCode/instascan.min.js') }}"></script>
<!--<script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>-->
<script type="text/javascript">
    var scanner = new Instascan.Scanner({
        video: document.getElementById('preview'),
        scanPeriod: 5,
        mirror: false
    });
    scanner.addListener('scan', function(content) {
        markAttendance(content);
        //window.location.href=content;
    });
    Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
            scanner.start(cameras[1]);
            $('[name="options"]').on('change', function() {
                if ($(this).val() == 1) {
                    if (cameras[0] != "") {
                        scanner.start(cameras[0]);
                    } else {
                        alert('No Front camera found!');
                    }
                } else if ($(this).val() == 2) {
                    if (cameras[1] != "") {
                        scanner.start(cameras[1]);
                    } else {
                        alert('No Back camera found!');
                    }
                }
            });
        } else {
            console.error('No cameras found.');
            //alert('No cameras found.');
            $(".loader").hide();
        }
    }).catch(function(e) {
        console.error(e);
        $(".loader").hide();
    });

    function markAttendance(content) {
        
        $(".loader").show();
        var datetime = new Date().toLocaleString();
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: "{{ route('attendance.save') }}",
            method: 'post',
            data: {
                content: content,
                datetime: datetime,
            },
            success: function(response) {

                $("#success").hide();
                $('#error').hide();
                $("#success").html('');
                $('#error').html('');

                if(response.success)
                {
                    $("#success").html(response.success);
                    $('#success').show();
                }
                else
                {
                    $("#error").html(response.errors);
                    $('#error').show();
                }

                $(".loader").hide();
            },
            error: function(error) {
                $(".loader").hide();
                console.error("Error fetching form data: ", error);
            }


        });
    }
</script>
<!--<div class="btn-group btn-group-toggle mb-5" data-toggle="buttons">
    <label class="btn btn-primary active">
        <input type="radio" name="options" value="1" autocomplete="off"> Front Camera
    </label>
    <label class="btn btn-secondary">
        <input type="radio" name="options" value="2" autocomplete="off" checked> Back Camera
    </label>
</div>-->


@endsection