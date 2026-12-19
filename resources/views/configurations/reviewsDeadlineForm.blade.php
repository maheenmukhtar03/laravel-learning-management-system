@extends('layouts.master')
@section('head')
    <title>Goal Objectives</title>
@endsection

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Set Reviews Deadlines</h4>
        </div>
    </div>
</div>

<div class="alert alert-danger"  id="error"   style="display:none"></div>
<div class="alert alert-success" id="success" style="display:none"></div>
<form id="reviewDeadlineForm" class="container mt-4">
    <!-- Mid Year Review Start -->
    <div class="row mb-3">
        <label for="midYearStart" class="col-sm-3 col-form-label col-form-label-sm">Mid Year Review Start<span style="color: red"> * </span></label>
        <div class="col-sm-9 text-left">
            <div class="row">
                <div class="col-sm-4"> 
                    <select class="form-control form-control-sm" id="midYearStartMonth" name="midYearStartMonth" onchange="updateDays('midYearStart')">
                        <option value=''>Month</option>
                        <!-- Loop to generate month options dynamically -->
                        @if(!empty($months))
                            @foreach($months as $key => $value)
                                <option value="{{ $key }}" {{ old('midYearStartMonth', $midYearStartMonth) == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        @endif
                    </select>
                    <small id="midYearStartMonthDiv" class="text-danger d-block" style="display:none"></small>            
                </div>
                <div class="col-sm-4"> 
                    <select id="midYearStartDay" name="midYearStartDay" class="form-control form-control-sm">
                        <option value=''>Day</option>
                        <!-- Days will be dynamically updated here -->
                    </select>
                    <small id="midYearStartDayDiv" class="text-danger d-block" style="display:none"></small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mid Year Review End -->
    <div class="row mb-3">
        <label for="midYearEndMonth" class="col-sm-3 col-form-label col-form-label-sm">Mid Year Review End<span style="color: red"> * </span></label>
        <div class="col-sm-9 text-left">
            <div class="row">
                <div class="col-sm-4"> 
                    <select class="form-control form-control-sm" id="midYearEndMonth"  name="midYearEndMonth" onchange="updateDays('midYearEnd')">
                        <option value=''>Month</option>
                        @if(!empty($months) )
                            @foreach ($months as $key => $value)
                                <option value="{{ $key }}" {{ old('midYearEndMonth', $midYearEndMonth) == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        @endif
                    </select>
                    <small id="midYearEndMonthDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
                <div class="col-sm-4"> 
                    <select id="midYearEndDay" name="midYearEndDay" class="form-control form-control-sm">
                        <option value=''>Day</option>
                    </select>
                    <small id="midYearEndDayDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
            </div>
        </div>
    </div>
    <!-- Final Year Review Start -->
    <div class="row mb-3">
        <label for="finalYearStart" class="col-sm-3 col-form-label col-form-label-sm">Final Year Review Start<span style="color: red"> * </span></label>
        <div class="col-sm-9 text-left">
            <div class="row">
                <div class="col-sm-4"> 
                    <select class="form-control form-control-sm" id="finalYearStartMonth"  name="finalYearStartMonth" onchange="updateDays('finalYearStart')">
                        <option value=''>Month</option>
                        @if(!empty($months) )
                        @foreach ($months as $key => $value)
                            <option value="{{ $key }}" {{ old('finalYearStartMonth', $finalYearStartMonth) == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                        @endif
                    </select>
                    <small id="finalYearStartMonthDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
                <div class="col-sm-4"> 
                    <select id="finalYearStartDay" name="finalYearStartDay" class="form-control form-control-sm">
                        <option value=''>Day</option>
    
                    </select>
                    <small id="finalYearStartDayDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
            </div>
        </div>
    </div>
    <!-- Final Year Review End -->
    <div class="row mb-3">
        <label for="finalYearEnd" class="col-sm-3 col-form-label col-form-label-sm">Final Year Review End<span style="color: red"> * </span></label>
        <div class="col-sm-9 text-left">
            <div class="row">
                <div class="col-sm-4"> 
                    <select class="form-control form-control-sm" id="finalYearEndMonth"  name="finalYearEndMonth" onchange="updateDays('finalYearEnd')">
                        <option value=''>Month</option>
                        @if(!empty($months) )
                        @foreach ($months as $key => $value)
                            <option value="{{ $key }}" {{ old('finalYearEndMonth', $finalYearEndMonth) == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                        @endif
                    </select>
                    <small id="finalYearEndMonthDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
                <div class="col-sm-4"> 
                    <select id="finalYearEndDay" name="finalYearEndDay" class="form-control form-control-sm">
                        <option value=''>Day</option>
                        
                    </select>
                    <small id="finalYearEndDiv" class="text-danger d-block" style="display:none" ></small>
                </div>
            </div>
        </div>
    </div>
    <!-- Submit Button -->
    <div class="form-group row">
        <div class="col-sm-12 text-right">
            <button type="submit" class="btn btn-primary">Set Reviews Deadlines</button>
        </div>
    </div>
</form>

<script>
    const lastSelectedDays = {
        midYearStart: @json(old('midYearStartDay', $midYearStartDay)),
        midYearEnd: @json(old('midYearEndDay', $midYearEndDay)),
        finalYearStart: @json(old('finalYearStartDay', $finalYearStartDay)),
        finalYearEnd: @json(old('finalYearEndDay', $finalYearEndDay)),
    };
    // Function to update the days for each month dropdown (mid-year start, mid-year end, etc.)
    function updateDays(dropdownPrefix) {
        // $(".loader").show(); // Show loader when updating days
        
        const monthSelect = document.getElementById(dropdownPrefix + 'Month');
        const daySelect = document.getElementById(dropdownPrefix + 'Day');
        const month = monthSelect.value;
        
        // Clear previous day options
        daySelect.innerHTML = "<option value=''>Select Day</option>";

        if (!month) {
            // $(".loader").hide(); // Hide loader if no month is selected
            return;
        }

        // Days in each month (non-leap year by default)
        const daysInMonth = {
            '1': 31, '2': 28, '3': 31, '4': 30, '5': 31, '6': 30, '7': 31, '8': 31, '9': 30, '10': 31, '11': 30, '12': 31
        };

        // Leap year check for February
        const year = new Date().getFullYear();
        if (month === '2' && (year % 4 === 0 && (year % 100 !== 0 || year % 400 === 0))) {
            daysInMonth['2'] = 29; // Adjust February for leap year
        }

        // Populate day options
        for (let i = 1; i <= daysInMonth[month]; i++) {
            let option = document.createElement('option');
            option.value = i;
            option.textContent = i;
            daySelect.appendChild(option);
        }

        if (lastSelectedDays[dropdownPrefix] && lastSelectedDays[dropdownPrefix] <= daysInMonth[month]) {
            daySelect.value = lastSelectedDays[dropdownPrefix]; // Preselect the saved day
        }
    }

    // Optionally call the function on page load for default selection (if needed)
    window.onload = function() {
        updateDays('midYearStart');
        updateDays('midYearEnd');
        updateDays('finalYearStart');
        updateDays('finalYearEnd');
    };
</script>

    
<script>
    // Submit form and make AJAX call
    $("#reviewDeadlineForm").on("submit", function(event) {
        event.preventDefault();
        $(".loader").show();

        var midYearStartMonth   = $("#midYearStartMonth").val().trim();
        var midYearStartDay     = $("#midYearStartDay").val().trim();
        var midYearEndMonth     = $("#midYearEndMonth").val().trim();
        var midYearEndDay       = $("#midYearEndDay").val().trim();
        var finalYearStartMonth = $("#finalYearStartMonth").val().trim();
        var finalYearStartDay   = $("#finalYearStartDay").val().trim();
        var finalYearEndMonth   = $("#finalYearEndMonth").val().trim();
        var finalYearEndDay     = $("#finalYearEndDay").val().trim();
        // Make AJAX call
        $.ajax({
            url: "{{ route('review.deadline.perform') }}",
            type: "POST",
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { 
                midYearStartMonth: midYearStartMonth,
                midYearStartDay: midYearStartDay,
                midYearEndMonth: midYearEndMonth,
                midYearEndDay: midYearEndDay,
                finalYearStartMonth: finalYearStartMonth,
                finalYearStartDay: finalYearStartDay,
                finalYearEndMonth: finalYearEndMonth,
                finalYearEndDay: finalYearEndDay,

            },
            success: function(response) {
                $(".loader").show();
                $("#success").hide();
                $('#error').hide();
                $("#success").html('');
                $('#error').html('');

                // Handle success response
                $('#midYearStartMonthDiv').html('');
                $('#midYearStartDayDiv').html('');
                $('#midYearEndMonthDiv').html('');
                $('#midYearEndDayDiv').html('');
                $('#finalYearStartMonthDiv').html('');
                $('#finalYearStartDayDiv').html('');
                $('#finalYearEndDayDiv').html('');
                $('#finalYearEndDayDiv').html('');

                if(response.errors)
                {
                    $('#midYearStartMonthDiv').show();
                    $('#midYearStartMonthDiv').append(response.errors.midYearStartMonth);
                    $('#midYearStartDayDiv').show();
                    $('#midYearStartDayDiv').append(response.errors.midYearStartDay);
                    $('#midYearEndMonthDiv').show();
                    $('#midYearEndMonthDiv').append(response.errors.midYearEndMonth);
                    $('#midYearEndDayDiv').show();
                    $('#midYearEndDayDiv').append(response.errors.midYearEndDay);
                    $('#finalYearStartMonthDiv').show();
                    $('#finalYearStartMonthDiv').append(response.errors.finalYearStartMonth);
                    $('#finalYearStartDayDiv').show();
                    $('#finalYearStartDayDiv').append(response.errors.finalYearStartDay);
                    $('#finalYearEndMonthDiv').show();
                    $('#finalYearEndMonthDiv').append(response.errors.finalYearEndMonth);
                    $('#finalYearEndDayDiv').show();
                    $('#finalYearEndDayDiv').append(response.errors.finalYearEndDay);
                    $(".loader").hide();
                }
                else if (response.message) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '{{route('review.deadline.form')}}';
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