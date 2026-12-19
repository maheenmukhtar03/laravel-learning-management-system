@extends('layouts.master')

@section('content')
    

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Permissions</h4>
        </div>
    </div>
    <div class="filters-forms col-lg-3 ml-auto">
        <div class="add-records-btns d-flex justify-content-end align-items-end">
            <div class="d-flex flex-column">
                <div class="action-btns">
                    <a href="{{ route('permissions.create') }}" class="bg-transparent btn p-0"><i class="fa fa-plus"></i> Add permissions </a>
                </div>
            </div>
        </div>
    </div> 
</div>
    <div class="bg-light p-4 rounded"  style="overflow:auto;">
        <table class="table table-striped">
            <thead>
            <tr>
                <td scope="col" width="40%">Description</td>
                <td scope="col" width="15%">Name</td>
                <td scope="col">Guard</td> 
                <td scope="col" colspan="3" width="1%"></td> 
            </tr>
            </thead>
            <tbody>
                @foreach($permissions as $permission)

                        @php
                            $routeDescription = config('constants.admin_action_with_description');
                            $description = $permission->name;
                        @endphp
                        
                        @if(!empty($routeDescription[$permission->name]))
                            @php $description = $routeDescription[$permission->name]; @endphp
                        @endif

                    <tr>
                        <td>{{ $description }}</td>
                        <td>{{ $permission->name }}</td>
                        <td>{{ $permission->guard_name }}</td>
                        <td><a href="{{ route('permissions.edit', $permission->id) }}" class="text-dark"><i class="fas fa-pencil-alt"></i></a></td>
                        <td>
                            {!! Form::open(['method' => 'DELETE','route' => ['permissions.destroy', $permission->id],'style'=>'display:inline']) !!}
                            <!-- {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!} -->
                            <button class="p-0 border-0 bg-transparent text-dark " type="submit"><i  class="fa fa-trash-alt "></i></button>
                            {!! Form::close() !!}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
