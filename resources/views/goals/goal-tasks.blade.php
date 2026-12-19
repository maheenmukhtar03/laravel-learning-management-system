<div class="add-records-btns d-flex justify-content-end">
    <div class="d-flex flex-column">
        <div class="action-btns">
            <a href="{{ route('goals.form', ['goal' => $goalObjectiveId]) }}" type="button"
                class="bg-transparent btn"><span><i class="fa fa-plus"></i> Add Goals </span></a>
        </div>
    </div>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col" width="1%">No.</th>
            <th scope="col" class="goal-details">Goal Title</th>
            <th scope="col" class="goal-details">Goal Type</th>
            <th scope="col" class="goal-details">Goal Weightage</th>
            <th scope="col" class="goal-details">Goal Details</th>
            <th scope="col" width="1%" colspan="3">Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($allGoals)>0)
            @foreach($allGoals as $tasks)
                <tr>
                    <td>{{ Arr::get($tasks,'id') }}</td>
                    <td>{{ Arr::get($tasks,'title') }}</td>
                    <td>
                    @if($tasks->type !== 'b')
                        {!! config('constants.goal_type.f') !!}
                    @else
                        {!! config('constants.goal_type.b') !!}
                    @endif
                    </td>
                    <td>{{ Arr::get($tasks,'weightage') }}%</td>
                    <td class="goal-details">
                        <div>
                            {!! Arr::get($tasks,'description') !!}
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('task.edit', ['id' => $tasks->id]) }}" class=""><i class="fas fa-pencil-alt text-dark"></i></a>
                    </td>
                    <td>
                        {!! Form::open(['method' => 'DELETE','route' => ['goals.destroy', $tasks->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                        {!! Form::button('<i class="fa fa-trash-alt text-dark"></i>', ['type' => 'submit', 'class' => 'border-0 bg-tranparent p-0'] )  !!}
                        {!! Form::close() !!}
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