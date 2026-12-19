@extends('layouts.master')

@section('content')
    <div class="d-flex justify-content-between mb-4">
            <div class="col-lg-9">
                <div class="overview-wrap">
                    <h4 class="font-weight-normal">Users</h4>
                </div>
            </div>
            <div class="filters-forms col-lg-3 ml-auto">
                <form action="{{ route('users.index') }}" method="GET">
                    <div class="form-group row align-items-center d-flex flex-column mb-0 justify-content-end mx-auto">
                        <input type="text" class="form-control form-control-sm" name="search" placeholder="Search by Personnel No, Name, or Email" value="{{ request('search') }}">
                    <div class="text-right w-100 my-2">
                        <button class="btn btn-sm btn-secondary mr-2" type="submit">Search</button>
                        <button class="btn btn-sm btn-secondary" type="button" onclick="window.location='users'">Reset</button>
                    </div>
                    </div>
                </form>  
                <div class="add-records-btns d-flex justify-content-end align-items-end">
                    <div class="d-flex flex-column">
                        <div class="action-btns">
                            <a href="{{ route('users.create') }}" class="bg-transparent btn p-0"><i class="fa fa-user-plus"></i> Add new user</a>
                            <a href="{{ route('import.form') }}" class="bg-transparent btn p-0"><i class="fa fa-upload"></i> Import users</a>
                        </div>
                    </div>
                </div>
            </div> 
    </div>

    <div class="bg-light p-4 rounded " style="overflow:auto;">
    <table class="table table-striped">
        <thead>
        <tr>
            <td scope="col" width="1%">#</td>
            <td scope="col" width="10%">Employee Id</td>
            <td scope="col" width="10%">Name</td>
            <td scope="col">Email</td>
       
            <td scope="col" width="10%">Joining Date</td>
            <td scope="col" width="10%">Roles</td>
            <td scope="col" width="10%">Title</td>
            <td scope="col" width="10%">Busniess Unit Name</td>
            <td scope="col" width="10%">Department Name</td>
            
            <td scope="col" width="1%" colspan="3">Actions</td>  
        </tr>
        </thead>
        <tbody>
            @if(!$users->isEmpty())
                @foreach($users as $user)
                    <tr>
                        <th scope="row">{{ $user->id }}</th>
                        <td>{{ $user->employee_id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>@if(!empty($user->joining_date)) {{ date('d M Y', strtotime($user->joining_date)) }} @else N/A @endif</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge bg-gray">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $user->position}}</td>
                        <td>@if(!empty($user->business_unit)) {{ $user->business_unit}} @else N/A @endif</td>
                        <td>@if(!empty($user->department)) {{ $user->department }} @else N/A @endif </td>
                        <td><a href="{{ route('users.show', $user->id) }}" class="text-dark"><i class="fa fa-eye"></i></a></td>
                        <td><a href="{{ route('users.edit', $user->id) }}" class="text-dark"><i class="fas fa-pencil-alt"></i></a></td>
                        <td>
                            {!! Form::open(['method' => 'DELETE','route' => ['users.destroy', $user->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                            <!-- {!! Form::submit('<i class="fa fas fa-trash-alt"></i>', ['class' => 'btn btn-danger btn-sm']) !!} -->
                            <!-- {!! Form::submit('<i class="fa fa-trash-alt"></i>', ['class' => 'btn btn-danger btn-sm']) !!} -->
                            <button class="p-0 border-0 bg-transparent " type="submit"><i  class="fa fa-trash-alt"></i></button>
                            {!! Form::close() !!}
                        </td>
                    </tr>
                @endforeach
            @else    
                <tr>
                    <td colspan="12" class="text-center">!!No record found!!</td>   
                </tr>    
            @endif
        </tbody>
    </table>
    <div class="d-flex">
        {!! $users->links() !!}
    </div>
</div>
   

<script>
    $(document).ready(function () {
        // When the form is submitted
        $('#importForm').on('submit', function (event) {
            event.preventDefault();  // Prevent default form submission

            // Show the loader while the request is being processed
            $(".loader").show();

            // Disable the submit button to prevent multiple submissions
            $('#submit').prop('disabled', true);

            // Create a new FormData object
            var formData = new FormData(this);

            // Make the AJAX request
            $.ajax({
                url: $(this).attr('action'),  // Form action URL
                type: 'POST',  // Form method
                data: formData,  // Data to be sent
                processData: false,  // Don't process the data
                contentType: false,  // Don't set content type (necessary for file upload)
                success: function(response) {
                    // Handle the successful response
                    toastr.success(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    // Hide the loader
                    $(".loader").hide();
                    // Enable the submit button again
                    $('#submit').prop('disabled', false);
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    toastr.error(error);
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    // Hide the loader
                    $(".loader").hide();
                    // Enable the submit button again
                    $('#submit').prop('disabled', false);
                }
            });
        });
    });
</script>
        
@endsection
