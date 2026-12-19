@extends('layouts.master')
@section('title', 'Edit Event')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="overview-wrap mb-5">
            <h4 class="font-weight-normal">{{ $event->title }}</h4>
        </div>
        <ul class="nav nav-tabs bg-greenish-white horizontal-tabs border-0" id="trainingTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link text-dark" id="sessions-tab" data-toggle="tab" href="#sessions" role="tab"
                    aria-controls="sessions" aria-selected="true">Sessions</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" id="general-tab" data-toggle="tab" href="#general" role="tab"
                    aria-controls="general" aria-selected="true">General</a>
            </li>
            <li class="nav-item">
                    <a class="nav-link text-dark" id="details-tab" data-toggle="tab" href="#details" role="tab"
                        aria-controls="details" aria-selected="false">Details</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark" id="participants-tab" data-toggle="tab" href="#participants" role="tab"
                    aria-controls="participants" aria-selected="false">Participants</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark" id="attendance-tab" data-toggle="tab" href="#attendance" role="tab"
                    aria-controls="attendance" aria-selected="false">Attendance</a>
            </li>

            
            
        </ul>
        <div class="tab-content tabmargin card-content" id="trainingTabsContent">

            <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                @include('events.detailsTab')
            </div>
            <div class="tab-pane fade" id="sessions" role="tabpanel" aria-labelledby="sessions-tab">
                @include('events.sessionsTab')
            </div>
            <div class="tab-pane fade" id="general" role="tabpanel" aria-labelledby="general-tab">
                @include('events.generalTab')
            </div>
            <div class="tab-pane fade" id="participants" role="tabpanel" aria-labelledby="participants-tab">
                @include('events.participantsTab')
            </div>
            <div class="tab-pane fade" id="attendance" role="tabpanel" aria-labelledby="attendance-tab">
                @include('events.attendanceTab')
            </div>

            

        </div>
    </div>
</div>

<script>
// Function to store the selected tab in local storage
    function storeSelectedTab(tabId) {
        localStorage.setItem('selectedEventTab', tabId);
    }

// Function to retrieve and set the selected tab from local storage
    function setSelectedTab() {
        const selectedEventTab = localStorage.getItem('selectedEventTab');
        if (selectedEventTab) {
            const tabLink = document.querySelector(`[data-toggle="tab"][href="#${selectedEventTab}"]`);
            if (tabLink) {
                tabLink.click(); // Programmatically click the tab link to show the saved tab
            }
        } else {
            // If no tab is stored in local storage, default to the General tab
            const sessionsTabLink = document.querySelector(`[data-toggle="tab"][href="#sessions"]`);
            if (sessionsTabLink) {
                sessionsTabLink.click();
            }
        }
    }

// Add an event listener to capture tab changes and store the selected tab
    document.addEventListener('DOMContentLoaded', function() {
        const tabLinks = document.querySelectorAll('[data-toggle="tab"]');
        tabLinks.forEach(function(tabLink) {
            tabLink.addEventListener('click', function() {
                storeSelectedTab(tabLink.getAttribute('href').substring(1));
            });
        });

        // Set the selected tab when the page loads
        setSelectedTab();
    });

    // $(document).ready(function() {
        setSelectedTab();
    // });
</script>
<script src="{{ asset('assets/js/color-picker.js')}}"></script>
<script src="{!! url('assets/js/datetimepicker/moment.min.js') !!}"></script>
<link href="{!! url('assets/css/datetimepicker/jquery.datetimepicker.min.css') !!}" rel="stylesheet" />
<script src="{!! url('assets/js/datetimepicker/jquery.datetimepicker.full.min.js') !!}"></script>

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
$(".newdate").datetimepicker({
    step: 30, //minutes
    format: 'DD-MM-YYYY H:mm',
    formatTime: "H:mm",
    formatDate: "DD/MM/YYYY",
    minDate: 0,
    minTime: 0, //default value set

    onSelectDate: function(currentDateTime) {
        var d = new Date();
        var todayDate = d.getDate();

        var minTime = 0;
        if (currentDateTime.getDate() != todayDate) {
            minTime = false;
        } else {
            $(this).val(d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear() + " " + d
                .getHours() + ":" + d.getMinutes());

        }

        this.setOptions({
            minTime: minTime
        });
    },

});
</script>
@endsection