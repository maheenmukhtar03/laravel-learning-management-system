@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Roles</h4>
        </div>
    </div>
    <div class="filters-forms col-lg-3 ml-auto">
        <div class="add-records-btns d-flex justify-content-end align-items-end">
            <div class="d-flex flex-column">
                <div class="action-btns">
                    <a href="{{ route('roles.create') }}" class="bg-transparent btn p-0"><i class="fa fa-plus"></i>Add role</a>
                </div>
            </div>
        </div>
    </div> 
</div>

<div class="bg-light p-4 rounded"  style="overflow:auto;">
    <table class="table table-striped">
          <tr>
             <td width="1%">No</td>
             <td>Name</td>
             <td width="3%" colspan="3">Action</td>
          </tr>
            @foreach ($roles as $key => $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>
                    <a class="text-dark" href="{{ route('roles.show', $role->id) }}"><i class="fa fa-eye"></i></a>
                </td>
                <td>
                    <a class="text-dark" href="{{ route('roles.edit', $role->id) }}"><i class="fas fa-pencil-alt"></i></a>
                </td>
                <td>
                    {!! Form::open(['method' => 'DELETE','route' => ['roles.destroy', $role->id],'style'=>'display:inline']) !!}
                    <button class="p-0 border-0 bg-transparent text-dark " type="submit"><i  class="fa fa-trash-alt "></i></button>
                    {!! Form::close() !!}
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

<div class="d-flex">
    {!! $roles->links() !!}
</div>
    
@endsection
