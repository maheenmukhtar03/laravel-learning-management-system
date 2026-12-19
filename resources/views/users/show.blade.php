
@extends('layouts.master')

@section('content')
    <div class="bg-light p-4 rounded">
        <h1>Show user</h1>

        <div class="container mt-4">

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="employee_id" class="form-label">Employee Id</label>
                        <p id="employee_id" class="form-control-static">{{ $user->employee_id }}</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="position" class="form-label">Position</label>
                        <p id="position" class="form-control-static">@if(!empty($user->position)){{ $user->position }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="name" class="form-label">Name</label>
                        <p id="name" class="form-control-static">@if(!empty($user->name)){{ $user->name }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="father_name" class="form-label">Father's Name</label>
                        <p id="father_name" class="form-control-static">@if(!empty($user->father_name)){{ $user->father_name }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="joining_date" class="form-label">Joining Date</label>
                        <p id="joining_date" class="form-control-static">@if(!empty($user->joining_date)){{ date('d-M-Y', strtotime($user->joining_date))  }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="confirmation_date" class="form-label">Confirmation Date</label>
                        <p id="confirmation_date" class="form-control-static">@if(!empty($user->confirmation_date)){{ date('d-M-Y', strtotime($user->confirmation_date))  }} @else N/A @endif</p>
                    </div>
                </div>
            </div>


            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="last_working_date" class="form-label">Last Working Date</label>
                        <p id="last_working_date" class="form-control-static">@if(!empty($user->last_working_date)){{ date('d-M-Y', strtotime($user->last_working_date))  }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="employment_type" class="form-label">Worker Type</label>
                        <p id="employment_type" class="form-control-static">@if(!empty($user->employment_type)){{ $user->employment_type }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="job" class="form-label">Job</label>
                        <p id="job" class="form-control-static">@if(!empty($user->job)){{ $user->job }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="job_type" class="form-label">Job Type</label>
                        <p id="job_type" class="form-control-static">@if(!empty($user->job_type)){{ $user->job_type }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="grade" class="form-label">Grade</label>
                        <p id="grade" class="form-control-static">@if(!empty($user->grade)){{ $user->grade }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="region" class="form-label">Region</label>
                        <p id="region" class="form-control-static">@if(!empty($user->region)){{ $user->region }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="department" class="form-label">Department</label>
                        <p id="department" class="form-control-static">@if(!empty($user->department)){{ $user->department }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="business_unit" class="form-label">Business Unit</label>
                        <p id="business_unit" class="form-control-static">@if(!empty($user->business_unit)){{ $user->business_unit }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="location" class="form-label">Location</label>
                        <p id="location" class="form-control-static">@if(!empty($user->location)){{ $user->location }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="unit" class="form-label">Unit</label>
                        <p id="unit" class="form-control-static">@if(!empty($user->unit)){{ $user->unit }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="city" class="form-label">City</label>
                        <p id="city" class="form-control-static">@if(!empty($user->city)){{ $user->city }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="office_location" class="form-label">Office Location</label>
                        <p id="office_location" class="form-control-static">@if(!empty($user->office_location)){{ $user->office_location }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="reporting_manager_id" class="form-label">Reporting Manager ID</label>
                        <p id="reporting_manager_id" class="form-control-static">@if(!empty($user->reporting_manager_id)){{ $user->reporting_manager_id }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="reporting_manager_name" class="form-label">Reporting Manager Name</label>
                        <p id="reporting_manager_name" class="form-control-static">@if(!empty($user->reporting_manager_name)){{ $user->reporting_manager_name }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="birth_date" class="form-label">Birth Date</label>
                        <p id="birth_date" class="form-control-static">@if(!empty($user->birth_date)){{ date('d-M-Y', strtotime($user->birth_date))  }} @else N/A @endif</p>
					</div>
                    <div class="col-sm-6">
                        <label for="gender" class="form-label">Gender</label>
                        <p id="gender" class="form-control-static">@if(!empty($user->gender)){{ $user->gender }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="marital_status" class="form-label">Marital Status</label>
                        <p id="marital_status" class="form-control-static">@if(!empty($user->marital_status)){{ $user->marital_status }} @else N/A @endif</p>
					</div>
                    <div class="col-sm-6">
                        <label for="religion" class="form-label">Religion</label>
                        <p id="religion" class="form-control-static">@if(!empty($user->religion)){{ $user->religion }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="cnic" class="form-label">CNIC</label>
                        <p id="cnic" class="form-control-static">@if(!empty($user->cnic)){{ $user->cnic }} @else N/A @endif</p>
					</div>
                    <div class="col-sm-6">
                        <label for="education" class="form-label">Education</label>
                        <p id="education" class="form-control-static">@if(!empty($user->education)){{ $user->education }} @else N/A @endif</p>
                    </div>
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-6">
                        <label for="phone" class="form-label">Primary Contact Phone</label>
                        <p id="phone" class="form-control-static">@if(!empty($user->phone)){{ $user->phone }} @else N/A @endif</p>
                    </div>
                    <div class="col-sm-6">
                        <label for="email" class="form-label">Email</label>
                        <p id="email" class="form-control-static">@if(!empty($user->email)){{ $user->email }} @else N/A @endif</p>
                    </div>
                </div>
            </div>


            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-12">
                        <label for="address" class="form-label">Address Street</label>
                        <p id="address" class="form-control-static">@if(!empty($user->address)){{ $user->address }} @else N/A @endif</p>
					</div>
                    
                </div>
            </div>

            <div class="mb-1">
                <div class="row">
                    <div class="col-sm-12">
                        <label for="role" class="form-label">Role</label>
                        <p id="role" class="form-control-static">@if(!empty($user->roles[0]->name)){{ $user->roles[0]->name }} @else N/A @endif</p>
					</div>
                    
                </div>
            </div>
        </div>
       
    </div>

    <div class="mt-4 ml-4">
        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-secondary">Edit</a>
        <a href="{{ route('users.index') }}" class="btn btn-default">Back</a>
    </div>
@endsection
