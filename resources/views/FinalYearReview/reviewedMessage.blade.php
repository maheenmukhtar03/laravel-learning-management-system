@extends('layouts.master')
@section('title', 'Final Year Review')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Final Year Review</h4>
    </div>
</div>

<div class="bg-light p-4 rounded">

    <div class="container mb-2">
       
        <div class="row mb-2">
            <!-- Start Month -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Employee code:</strong> @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'employee_id')}}@else {{Arr::get($user,'employee_id')}} @endif
                </div>
            </div>

            <!-- Start Year -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Name:</strong>
                    @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'name')}}@else {{Arr::get($user,'name')}} @endif
                </div>
            </div>
        </div>

        <div class="row mb-2">
            <!-- Start Month -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Designation:</strong> @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'position')}} @elseif(empty($isEmployeeRoleTypeSet)){{Arr::get($user,'position')}} @else N/A @endif
                </div>
            </div>

            <!-- Start Year -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Line Manager:</strong>
                    @if(!empty($isEmployeeRoleTypeSet)){{Arr::get($employeeData,'reporting_manager_name')}} @elseif(empty($isEmployeeRoleTypeSet)){{Arr::get($user,'reporting_manager_name')}} @else N/A @endif
                    {{-- @if(!empty($isEmployeeRoleTypeSet)){{ Arr::get($assignedByData->assignedBy,'name') }} @elseif(empty($isEmployeeRoleTypeSet)) {{ Arr::get($assignedByData->assignedBy,'name') }} @else N/A @endif --}}
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Start Month -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>Start:</strong> @if(Arr::get($goalObjectivesDates,'start_date')){{date('M, Y', strtotime(Arr::get($goalObjectivesDates,'start_date')))}} @endif
                </div>
            </div>

            <!-- Start Year -->
            <div class="col-md-6">
                <div class="p-3 border bg-light">
                    <strong>End:</strong>@if(Arr::get($goalObjectivesDates,'end_date')) {{date('M, Y', strtotime(Arr::get($goalObjectivesDates,'end_date')))}} @endif
                </div>
            </div>
        </div>
        
        <h4 class="text-center">{{$reviewedMessage}}</h4>

    </div>
</div>

@endsection