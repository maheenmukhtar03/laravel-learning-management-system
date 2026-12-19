@extends('layouts.master')

@section('content')
    <div class="bg-light p-4 rounded">
        <h1>Add new user</h1>
        <div class="lead">
            Add new user and assign role.
        </div>

        <div class="container mt-4">
            <form method="POST" action="">
                @csrf
                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="employee_id" class="form-label">Employee Id</label>
                            <input value="{{ old('employee_id') }}" type="text" class="form-control" maxlength="20" name="employee_id" placeholder="Employee Id">
                            @if ($errors->has('employee_id'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('employee_id') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="position" class="form-label">Position</label>
                            <input value="{{ old('position') }}" type="text" class="form-control" maxlength="255" name="position" placeholder="Position">
                            @if ($errors->has('position'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('position') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="PassWord" class="form-label">Password</label>
                            <input type="password" autocomplete="off" class="form-control" id="password"
                                placeholder="Enter Password" name="password" maxlength="20">
                            @if ($errors->has('password'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('password') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                        <label for="PassWord" class="form-label">Confirm Password</label>
                            <input type="password" autocomplete="off" class="form-control" id="confirm_password"
                                placeholder="Enter Confirm Password" name="confirm_password" maxlength="20">
                            @if ($errors->has('confirm_password'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('confirm_password') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="name" class="form-label">Name</label>
                            <input value="{{ old('name') }}" type="text" class="form-control" maxlength="255" name="name" placeholder="Name">
                            @if ($errors->has('name'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('name') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="father_name" class="form-label">Father Name</label>
                            <input value="{{ old('father_name') }}" type="text" class="form-control" maxlength="255" name="father_name"
                                placeholder="Father's Name">
                            @if ($errors->has('father_name'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('father_name') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="joining_date" class="form-label">Joining Date</label>
                            <input value="{{ old('joining_date') }}" type="text" class="form-control datetime" maxlength="20" name="joining_date"
                                placeholder="Joining Date">
                            @if ($errors->has('joining_date'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('joining_date') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="confirmation_date" class="form-label">Confirmation Date</label>
                            <input value="{{ old('confirmation_date') }}" type="text" class="form-control datetime" maxlength="20" name="confirmation_date"
                                placeholder="Confirmation Date">
                            @if ($errors->has('confirmation_date'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('confirmation_date') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="last_working_date" class="form-label">Last Working Date(If Terminated)</label>
                            <input value="{{ old('last_working_date') }}" type="text" class="form-control datetime" maxlength="20" name="last_working_date"
                            placeholder="Last Working Date">                               
                            @if ($errors->has('last_working_date'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('last_working_date') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="employment_type" class="form-label">Employment Type</label>
                            <select name="employment_type" id="employment_type" class="form-control">
                                <option value="">Select Employment Type</option>
                                @foreach (config('constants.employment_type') as $value)
                                    @if (old('employment_type') == $value)
                                        <option value="{{ $value }}" selected>{{ $value }}</option>
                                    @else
                                        <option value="{{ $value }}">{{ $value }}</option>
                                    @endif                        
                                @endforeach
                            </select>
                            @if ($errors->has('employment_type'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('employment_type') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="job" class="form-label">Job</label>
                            <input value="{{ old('job') }}" type="text" class="form-control" maxlength="20" name="job"
                            placeholder="Job">                               
                            @if ($errors->has('job'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('job') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="job_type" class="form-label">Job Type</label>
                            <select name="job_type" id="job_type" class="form-control">
                                <option value="">Select Job Type</option>
                                @foreach (config('constants.job_type') as $value)
                                    @if (old('job_type') == $value)
                                        <option value="{{ $value }}" selected>{{ $value }}</option>
                                    @else
                                        <option value="{{ $value }}">{{ $value }}</option>
                                    @endif                        
                                @endforeach
                            </select>
                            @if ($errors->has('job_type'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('job_type') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="grade" class="form-label">Grade</label>
                            <input value="{{ old('grade') }}" type="text" class="form-control" maxlength="20" name="grade"
                            placeholder="Grade">                               
                            @if ($errors->has('grade'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('grade') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="region" class="form-label">Region</label>
                            <input value="{{ old('region') }}" type="text" class="form-control" maxlength="20" name="region"
                            placeholder="Region">                               
                            @if ($errors->has('region'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('region') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                
                
                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="business_unit" class="form-label">Business Unit</label>
                            <input value="{{ old('business_unit') }}" type="text" class="form-control" maxlength="20" name="business_unit"
                            placeholder="Business Unit">
                            @if ($errors->has('business_unit'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('business_unit') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="department" class="form-label">Department</label>
                            <input value="{{ old('department') }}" type="text" class="form-control" maxlength="20" name="department"
                            placeholder="Department">
                            @if ($errors->has('department'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('department') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="location" class="form-label">Location</label>
                            <input value="{{ old('location') }}" type="text" class="form-control" maxlength="20" name="location"
                            placeholder="Location">                               
                            @if ($errors->has('location'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('location') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="unit" class="form-label">Unit</label>
                            <input value="{{ old('unit') }}" type="text" class="form-control" maxlength="20" name="unit"
                            placeholder="Unit">                               
                            @if ($errors->has('unit'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('unit') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="city" class="form-label">City</label>
                            <input value="{{ old('city') }}" type="text" class="form-control" maxlength="20" name="city"
                            placeholder="City">                               
                            @if ($errors->has('city'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('city') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="office_location" class="form-label">Office Location</label>
                            <input value="{{ old('office_location') }}" type="text" class="form-control" maxlength="20" name="office_location"
                            placeholder="Office Location">                               
                            @if ($errors->has('office_location'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('office_location') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="reporting_manager_id" class="form-label">Reporting Manager ID</label>
                            <input value="{{ old('reporting_manager_id') }}" type="text" class="form-control" maxlength="20" name="reporting_manager_id"
                            placeholder="Reporting Manager ID">                               
                            @if ($errors->has('reporting_manager_id'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('reporting_manager_id') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="reporting_manager_name" class="form-label">Reporting Manager Name</label>
                            <input value="{{ old('reporting_manager_name') }}" type="text" class="form-control" maxlength="20" name="reporting_manager_name"
                            placeholder="Reporting Manager Name">                               
                            @if ($errors->has('reporting_manager_name'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('reporting_manager_name') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="birth_date" class="form-label">Birth Date</label>
                            <input value="{{ old('birth_date') }}" type="text" class="form-control datetime" maxlength="20" name="birth_date"
                            placeholder="Birth Date">                               
                            @if ($errors->has('birth_date'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('birth_date') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-control">
                                <option value="">Select Gender</option>
                                @foreach (config('constants.gender_options') as  $value)
                                    @if (old('gender') == $value)
                                        <option value="{{ $value }}" selected>{{ $value }}</option>
                                    @else
                                        <option value="{{ $value }}">{{ $value }}</option>
                                    @endif                        
                                @endforeach
                            </select>
                            @if ($errors->has('gender'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('gender') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="marital_status" class="form-label">Marital Status</label>
                            <select name="marital_status" id="marital_status" class="form-control">
                                <option value="">Select Marital Status</option>
                                @foreach (config('constants.marital_status') as  $value)
                                    @if (old('marital_status') == $value)
                                        <option value="{{ $value }}" selected>{{ $value }}</option>
                                    @else
                                        <option value="{{ $value }}">{{ $value }}</option>
                                    @endif                        
                                @endforeach
                            </select>
                            @if ($errors->has('marital_status'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('marital_status') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="religion" class="form-label">Religion</label>
                            <input value="{{ old('religion') }}" type="text" class="form-control" maxlength="20" name="religion"
                            placeholder="Religion">                               
                            @if ($errors->has('religion'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('religion') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="cnic" class="form-label">CNIC</label>
                            <input value="{{ old('cnic') }}" type="text" class="form-control" maxlength="13" name="cnic" onkeydown="return isNumberKey(this);"
                            placeholder="CNIC">                               
                            @if ($errors->has('cnic'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('cnic') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="education" class="form-label">Education</label>
                            <input value="{{ old('education') }}" type="text" class="form-control" maxlength="20" name="education"
                            placeholder="Education">                               
                            @if ($errors->has('education'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('education') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="email" class="form-label">Email</label>
                            <input value="{{ old('email') }}" type="email" class="form-control" maxlength="255" name="email"
                                placeholder="Email address">
                            @if ($errors->has('email'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('email') }}</div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="name" class="form-label">Primary Contact Phone</label>
                            <input value="{{ old('phone') }}" type="text" class="form-control" maxlength="11" name="phone" placeholder="Primary Contact Phone" onkeydown="return isNumberKey(this);">
                            @if ($errors->has('phone'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('phone') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Address</label>
                    <input value="{{ old('address') }}" type="text" class="form-control" maxlength="255" name="address" placeholder="Address">
                    @if ($errors->has('address'))
                        <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('address') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                            <select class="form-control" 
                                name="role" rel="{{old('role')}}" >
                                <option value="">Select role</option>
                                @foreach($roles as $role)
                                    @if(old('role') == Arr::get($role, 'id'))
                                        <option value="{{ trim(Arr::get($role, 'id')) }}" selected>{{trim(Arr::get($role, 'name'))}}</option>
                                    @else                 
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endif            
                                @endforeach
                            </select>
                            @if($errors->has('role'))
                                <div class="col-sm-10  mt-2 text-danger">{{ $errors->first('role') }}</div>
                            @endif  
                </div>

            
                <div class="mb-3">
                    <button type="submit" class="btn btn-secondary">Save user</button>
                    <a href="{{ route('users.index') }}" class="btn btn-default">Back</a>
                </div>
            </form>
        </div>

    </div>

    <script src="{{ asset('assets/js/color-picker.js')}}"></script>

<script>
    jQuery.datetimepicker.setDateFormatter({
      parseDate: function(date, format) {
        var d = moment(date, format);
        return d.isValid() ? d.toDate() : false;
      },
      formatDate: function(date, format) {
        return moment(date).format(format);
      }
    });
    
    
    //try to use different date format
    $(".datetime").datetimepicker({
      step: 30, //minutes
      format: 'YYYY-MM-DD H:mm',
      formatTime: "H:mm",
      formatDate: "YYYY/MM/DD",
      //minDate : 0,
      //minTime:0, //default value set
    
      onSelectDate:function (currentDateTime) {
        var d = new Date();
        var todayDate = d.getDate();
    
       var minTime = 0;
        if (currentDateTime.getDate() != todayDate) { 
            minTime = false;
        }
        else{
            $(this).val( d.getDate()+"-"+(d.getMonth()+1)+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes());

        }
        
            this.setOptions({
            minTime:minTime
        });
      },
    
    });

    </script>
@endsection
