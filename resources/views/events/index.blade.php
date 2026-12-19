@extends('layouts.master')
@section('title', 'Events')

@section('content')
    
<div class="d-flex justify-content-between mb-4">
    <div class="overview-wrap">
        <h4 class="font-weight-normal">Events</h4>
    </div>
</div>
<div class="bg-light p-4 rounded">
        <table class="table table-striped">
            <thead>
            <tr>
                <td scope="col" width="1%">#</td>
                <td scope="col">Title</td>
                <td scope="col">Trainer</td>
                <td scope="col" width="1%" colspan="3">Action</th>  
            </tr>
            </thead>
            <tbody>
                @if(count($events) > 0)
                    @foreach($events as $event)
                        <tr>
                            <th scope="row">{{ $event->id }}</th>
                            <td width="20%">{{ $event->title }}</td>
                            <td width="20%">{{ $event->trainer }}</td>
                            <td><a href="{{ route('events.editForm', ['event' => $event->id]) }}" class=""><i class="fas fa-pencil-alt text-dark"></i></a></td>
                            <td><a href="{{ route('employee.feedback', ['eventId' => $event->id]) }}" class=""><i class="fas fa-comment text-dark"></i></a></td>
                            <td>
                            {!! Form::open(['method' => 'DELETE','route' => ['events.destroy', $event->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                                {!! Form::button('<i class="fa fa-trash-alt text-dark"></i>', ['type' => 'submit', 'class' => 'border-0 bg-tranparent p-0'] )  !!}
                                {!! Form::close() !!}
                            </td>
                        </tr>
                    @endforeach
                @else
                        <tr>
                            <td colspan="9" align="center">!!No Record Found!!</td>
                        </tr>
                @endif    
            </tbody>
        </table>
</div>

<div class="d-flex justify-content-center">
    {{ $events->links() }}
</div>
   

@endsection


