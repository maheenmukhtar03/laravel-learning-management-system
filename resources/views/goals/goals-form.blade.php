@extends('layouts.master')
@section('head')
    <title>Goal Objectives</title>
@endsection

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Add Goal Objectives</h4>
        </div>
    </div>
</div>
<div class="alert alert-danger"  id="error"   style="display:none"></div>
<div class="alert alert-success" id="success" style="display:none"></div>
<form id="goalSetForm" class="container mt-4">

    <!-- Title -->
    <div class="form-group row mb-3">
        <label for="title" class="col-sm-2 col-form-label">Title</label>
        <div class="col-sm-10">
            <input type="text" id="title" name="title" class="form-control" placeholder="Enter Goal Objective Title" />
            <small id="titleDiv" class="text-danger d-block" style="display:none" ></small>
        </div>
    </div>

    <!-- Start Month -->
    <div class="form-group row mb-3">
        <label for="start_month" class="col-sm-2 col-form-label">Start Month</label>
        <div class="col-sm-10">
            <select class="form-control" id="start_month"  name="start_month" >
                <option value=''>Month</option>
                @php $months = config('constants.months'); @endphp 
                @if(!empty($months))
                    @foreach($months as $key =>$value)
                        <option  value="{{trim($key)}}" >{{trim($value)}}</option>
                    @endforeach
                @endif
            </select>
            <small id="startMonthDiv" class="text-danger d-block" style="display:none" ></small>            
        </div>
    </div>

    <!-- Start Year -->
    <div class="form-group row mb-3">
        <label for="start_year" class="col-sm-2 col-form-label">Start Year</label>
        <div class="col-sm-10">
            <select id="start_year" name="start_year" class="form-control">
                <option value=''>Select Start Year</option>
                @php 
                    $now = date('Y'); 
                    $last = $now + 5; 
                @endphp
                @for ($i = $now; $i <= $last; $i++)
                    <option value="{{ $i }}" {{ old('end_year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <small id="startYearDiv" class="text-danger d-block" style="display:none" ></small>
        </div>
    </div>

    <!-- End Month -->
    <div class="form-group row mb-3">
        <label for="end_month" class="col-sm-2 col-form-label">End Month</label>
        <div class="col-sm-10">
            <select class="form-control" id="end_month"  name="end_month" >
                <option value=''>Month</option>
                @php $months = config('constants.months'); @endphp 
                @if(!empty($months))
                    @foreach($months as $key =>$value)
                        <option  value="{{trim($key)}}" >{{trim($value)}}</option>
                    @endforeach
                @endif
            </select>
            <small id="endMonthDiv" class="text-danger d-block" style="display:none" ></small>
        </div>
    </div>

    <!-- End Year -->
    <div class="form-group row mb-3">
        <label for="end_year" class="col-sm-2 col-form-label">End Year</label>
        <div class="col-sm-10">
            <select id="end_year" name="end_year" class="form-control">
                <option value=''>Select End Year</option>
                @php 
                    $now = date('Y'); 
                    $last = $now + 5; 
                @endphp
                @for ($i = $now; $i <= $last; $i++)
                    <option value="{{ $i }}" {{ old('end_year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <small id="endYearDiv" class="text-danger d-block" style="display:none" ></small>
        </div>
    </div>
    <!-- Submit Button -->
    <div class="form-group row">
        <div class="col-sm-12 text-right">
            <button type="submit" class="btn btn-primary">Add Goal Objectives</button>
        </div>
    </div>
</form>


<script>
    // Submit form and make AJAX call
    $("#goalSetForm").on("submit", function(event) {
        event.preventDefault();
        $(".loader").show();
        var title           = $("#title").val().trim();
        var start_year      = $("#start_year").val().trim();
        var start_month     = $("#start_month").val().trim();
        var end_year        = $("#end_year").val().trim();
        var end_month       = $("#end_month").val().trim();
        // Make AJAX call
        $.ajax({
            url: "{{ route('goals.objectives.set') }}",
            type: "POST",
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { 
                title: title,
                start_year: start_year,
                end_year: end_year,
                start_month: start_month,
                end_month: end_month,

            },
            success: function(response) {
                $(".loader").show();
                $("#success").hide();
                $('#error').hide();
                $("#success").html('');
                $('#error').html('');

                // Handle success response
                $('#titleDiv').html('');
                $('#startYearDiv').html('');
                $('#startMonthDiv').html('');
                $('#endYearDiv').html('');
                $('#endMonthDiv').html('');

                if(response.errors)
                {
                    $('#titleDiv').show();
                    $('#titleDiv').append(response.errors.title);
                    $('#startYearDiv').show();
                    $('#startYearDiv').append(response.errors.start_year);
                    $('#startMonthDiv').show();
                    $('#startMonthDiv').append(response.errors.start_month);
                    $('#endYearDiv').show();
                    $('#endYearDiv').append(response.errors.end_year);
                    $('#endMonthDiv').show();
                    $('#endMonthDiv').append(response.errors.end_month);
                    $(".loader").hide();
                }
                else if (response.message) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '/goals';
                    }, 1000);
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
    });
</script>
@endsection
