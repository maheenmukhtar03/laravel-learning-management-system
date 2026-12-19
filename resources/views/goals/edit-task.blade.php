@extends('layouts.master')
@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Edit Goal</h4>
        </div>
    </div>
</div>
<form action="{{ route('task.update') }}" id="updateGoalsForm" class="container mt-4" method="POST">
    @csrf
    <input type="text" hidden id="goal_id" name="goal_id" value="{{ $goalId }}"/>
    <!-- Title -->
    <div class="form-group row mb-3">
        <label for="goal_title" class="col-sm-2 col-form-label">Goal Title</label>
        <div class="col-sm-10">
            <input type="text" id="goal_title" name="goal_title" class="form-control" placeholder="Enter Goal Objective Title" value="{{ $goal->first()->title }}" />
            @if($errors->has('goal_title'))
                <small class="text-danger">{{ $errors->first('goal_title') }}</small>
            @endif
        </div>
    </div>

    <!-- Goal Type -->
    <div class="form-group row mb-3">
        <label for="goal_type" class="col-sm-2 col-form-label">Goal Type</label>
        <div class="col-sm-10">
            <select id="goal_type" class="form-control form-control-sm" name="goal_type">
                <option value="">Select Goal Type</option>
                @foreach (config('constants.goal_type') as $key => $value)
                    <option value="{{ $key }}" {{ $goal->first()->type == $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </select>
            @if($errors->has('goal_type'))
                <small class="text-danger">{{ $errors->first('goal_type') }}</small>
            @endif
        </div>
    </div>

    <!-- Goal Weightage -->
    <div class="form-group row mb-3">
        <label for="goal_weightage" class="col-sm-2 col-form-label">Goal Weightage</label>
        <div class="col-sm-10">
            <select id="goal_weightage" class="form-control form-control-sm" name="goal_weightage">
                @php $start = 5; $end = 100; @endphp
                <option value="">Select Goal Weightage</option>
                @for ($i = $start; $i <= $end; $i += 5)
                    <option value="{{ $i }}" {{ $goal->first()->weightage == $i ? 'selected' : '' }}>{{ $i }}%</option>
                @endfor
            </select>
            @if($errors->has('goal_weightage'))
                <small class="text-danger">{{ $errors->first('goal_weightage') }}</small>
            @endif
        </div>
    </div>

    <!-- Details -->
    <div class="form-group row mb-3">
        <label for="details" class="col-sm-2 col-form-label">KPIs/Success Criteria</label>
        <div class="col-sm-10">
            <textarea id="details" class="form-control details" name="details">{{ $goal->first()->description }}</textarea>
            @if($errors->has('details'))
                <small class="text-danger">{{ $errors->first('details') }}</small>
            @endif
        </div>
    </div>


    <!-- Submit Button -->
    <div class="form-group row align-items-center">
        <div class="offset-sm-2 col-lg-10 ">
            <a href="{{ route('goals.edit', $goalId) }}" class="btn btn-sm btn-secondary" style="margin-right: 10px;">Cancel</a>
            <input type="submit" class="btn btn-sm btn-secondary" value="Update" style="margin-left: 85%;">
        </div>
    </div>
</form>
<script>
    $( document ).ready(function() {
        
        $('.details').summernote({
    
        height:300,
    
        });
    });
</script>
@endsection