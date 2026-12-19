<div class="bg-light p-4 rounded">
    <form action="{{ route('goals.objectives.update') }}" method="POST">
        @csrf
        <input type="text" id="goal_objective_id" name="goal_objective_id" hidden value="{{ $goalObjectives->first()->id }}"/>
        
        <!-- Title -->
        <div class="form-group row mb-3">
            <label for="title" class="col-sm-2 col-form-label">Title</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Title" value="{{ old('title', $goalObjectives->first()->title) }}">
                @if($errors->has('title'))
                    <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('title') }}</div>
                @endif
            </div>
        </div>

        @php
            $start_date         = $goalObjectives->first()->start_date;
            $end_date           = $goalObjectives->first()->end_date;
            $start_date_parts   = explode('-', $start_date);
            $start_month        = $start_date_parts[1];
            $start_year         = $start_date_parts[0];
            $end_date_parts     = explode('-', $end_date);
            $end_month          = $end_date_parts[1];
            $end_year           = $end_date_parts[0];
        @endphp

        <!-- Start Month -->
        <div class="form-group row mb-3">
            <label for="start_month" class="col-sm-2 col-form-label">Start Month</label>
            <div class="col-sm-10">
                <select class="form-control" id="start_month"  name="start_month" >
                    <option value=''>Month</option>
                    @php $months = config('constants.months'); @endphp 
                    @if(!empty($months))
                        @foreach ($months as $key => $value)
                            <option value="{{ $key }}" {{ old('start_month', $start_month) == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    @endif
                </select>
                @if($errors->has('start_month'))
                    <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('start_month') }}</div>
                @endif      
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
                        <option value="{{ $i }}" {{ old('start_year', $start_year) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                @if($errors->has('start_year'))
                    <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('start_year') }}</div>
                @endif 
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
                        @foreach ($months as $key => $value)
                            <option value="{{ $key }}" {{ old('end_month', $end_month) == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    @endif
                </select>
                @if($errors->has('end_month'))
                    <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('end_month') }}</div>
                @endif 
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
                            <option value="{{ $i }}" {{ old('end_year', $end_year) == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                </select>
                @if($errors->has('end_year'))
                    <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('end_year') }}</div>
                @endif 
            </div>
        </div>        
        
        <div class="form-group row align-items-center">
            <div class="offset-sm-2 col-lg-10">
                <a href="{{ route('goals.index') }}" class="btn btn-sm btn-secondary" style="margin-right: 10px;">Cancel</a>
                <input type="submit" class="btn btn-sm btn-secondary" value="Update">
            </div>
        </div>
    </form>    
</div>

