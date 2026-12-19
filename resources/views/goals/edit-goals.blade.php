@extends('layouts.master')
@section('title', 'Edit Goals')

@section('content')

<style>
.goal-details {
    width: 50%; /* Adjust as needed */
    overflow: auto;
    white-space: nowrap; /* Prevent line breaks */
}
</style>


<div class="row">
    <div class="col-lg-12">
        <div class="overview-wrap mb-5">
            <h4 class="font-weight-normal">{{$goalObjectivesById->first()->title}}</h4>
        </div>
        <ul class="nav nav-tabs bg-greenish-white horizontal-tabs border-0" id="goalsTabs" role="tablist">
            @if($tabVisible)
                <li class="nav-item">
                    <a class="nav-link text-dark" id="general-tab" data-toggle="tab" href="#general" role="tab"
                        aria-controls="general" aria-selected="true">General</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" id="goals-tab" data-toggle="tab" href="#goals" role="tab"
                        aria-controls="goals" aria-selected="true">Goals</a>
                </li>
            @endif
            @if($approvalTabVisible)
            <li class="nav-item">
                <a class="nav-link text-dark" id="approval-tab" data-toggle="tab" href="#approval" role="tab"
                    aria-controls="approval" aria-selected="true">Goal Approvals</a>
            </li>
            @endif
            <li class="nav-item">
                <a class="nav-link text-dark" id="mid-year-tab" data-toggle="tab" href="#mid-year" role="tab"
                    aria-controls="mid-year" aria-selected="true">Mid Year Reviews</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" id="final-year-tab" data-toggle="tab" href="#final-year" role="tab"
                    aria-controls="final-year" aria-selected="true">Final Year Reviews</a>
            </li>
        </ul>
        <div class="tab-content tabmargin card-content" id="goalsTabsContent">
            <div class="tab-pane fade" id="general" role="tabpanel" aria-labelledby="goals-tab">
                @include('goals.edit-objectives')
            </div>
            <div class="tab-pane fade" id="goals" role="tabpanel" aria-labelledby="goals-tab">
                @include('goals.goal-tasks')
            </div>
            <div class="tab-pane fade" id="approval" role="tabpanel" aria-labelledby="goals-tab">
                @include('goals.approval-index')
            </div>
            <div class="tab-pane fade" id="mid-year" role="tabpanel" aria-labelledby="goals-tab">
                @include('goals.mid-year-reviews')
            </div>
            <div class="tab-pane fade" id="final-year" role="tabpanel" aria-labelledby="goals-tab">
                @include('goals.final-year-reviews')
            </div>
        </div>
    </div>
</div>
<script>
    // Function to store the selected tab in local storage
        function storeSelectedTab(tabId) {
            localStorage.setItem('selectedGoalTab', tabId);
        }
    
    // Function to retrieve and set the selected tab from local storage
        function setSelectedTab() {
            const selectedGoalTab = localStorage.getItem('selectedGoalTab');
            if (selectedGoalTab) {
                const tabLink = document.querySelector(`[data-toggle="tab"][href="#${selectedGoalTab}"]`);
                if (tabLink) {
                    tabLink.click(); // Programmatically click the tab link to show the saved tab
                }
            } else {
                // If no tab is stored in local storage, default to the Mid Year tab
                const midYearTabLink = document.querySelector(`[data-toggle="tab"][href="#mid-year"]`);
                if (midYearTabLink) {
                    midYearTabLink.click();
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
    
        $(document).ready(function() {
            setSelectedTab();
        });

    </script>
@endsection