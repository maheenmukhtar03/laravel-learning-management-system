@extends('layouts.master')

@section('content')
<div class="d-lg-flex justify-content-between d-block mb-4">
    <div class="col-lg-6">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Goals</h4>
        </div>
    </div>
    <div class="filters-forms col-lg-6 ml-auto">
        <div class="add-records-btns d-flex justify-content-end">
            <a href="{{ route('review.deadline.form') }}" type="button" class="btn bg-transparent mr-2 p-0"><i class="fa fa-plus"></i><span> Set Reviews Deadlines </span></a>
            <a href="{{ route('goals.objectives.form') }}" type="button" class="btn bg-transparent mr-2 p-0"><i class="fa fa-plus"></i><span> Add Goal Objectives </span></a>
        </div>
    </div>  
    
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col" width="1%">No.</th>
            <th scope="col" width="15%">Goal Objective Title</th>
            <th scope="col" width="15%">Start Date</th>
            <th scope="col" width="15%">End Date</th>
            <th scope="col" width="15%">Status</th>
            <th scope="col" width="15%">Created By</th>
            <th scope="col" width="1%" colspan="3">Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($goalObjectives)>0)
            @foreach($goalObjectives as $goals)
            <tr>
                <td>{{ Arr::get($goals,'id') }}</td>
                <td>{{ Arr::get($goals,'title') }}</td>
                <td>{{ date('d M Y', strtotime(Arr::get($goals,'start_date'))) }}</td>
                <td>{{ date('d M Y', strtotime(Arr::get($goals,'end_date'))) }}</td>
                <td>{{ Arr::get($goals['goalStatus'],'name') }}</td>
                <td>{{ $goals->user->name }}</td>
                <td>
                    <a href="{{ route('goals.edit', ['goal' => $goals->id]) }}" class=""><i class="fas fa-pencil-alt text-dark"></i></a>
                </td>
                <td>
                    @php
                        $goalExists = \App\Models\Goal::where('goal_objective_id', $goals->id)->exists();
                        $managerId              = \App\Models\GoalObjective::where(['id'=>$goals->id])->value('created_by');
                        $assignVisible          = false;

                        if($managerId == $userId)
                        {
                            $assignVisible = true;
                        }
                    @endphp
                    @if($assignVisible && !empty($goalExists))
                        <a type="button" href="{{ route('goals.assign.form', ['id' => $goals->id]) }}"><i class="fas fa-user-plus text-dark"></i></a>
                    @endif
                </td>
                <td>
                    @if($assignVisible)
                    {!! Form::open(['method' => 'DELETE','route' => ['goals.objectives.destroy', $goals->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                    {!! Form::button('<i class="fa fa-trash-alt text-dark"></i>', ['type' => 'submit', 'class' => 'border-0 bg-tranparent p-0'] )  !!}
                    {!! Form::close() !!}
                    @endif
                </td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="8" align="center">!!No Record Found!!</td>
            </tr>
        @endif
    </tbody>
</table>
@endsection