<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="bg-light p-4 rounded">
                <h1>Change Password </h1>
                <div class="lead">
                    Change your password here.
                </div>
                <br>
                <form action="{{ route('change.password.perform') }}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <label for="current_password" class="col-sm-2 col-form-label">Current Password <span class="text-danger"> * </span></label>
                        <div class="col-sm-10">
                            <input type="password" autocomplete="off" class="form-control" id="current_password"  name="current_password" maxlength="20" value="{{old('current_password')}}">
                        </div>
                        @if($errors->has('current_password'))
                            <div class="col-sm-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('current_password') }}</div>
                        @endif
                    </div>
                    <div class="form-group row">
                        <label for="new_password" class="col-sm-2 col-form-label">New Password <span class="text-danger"> * </span></label>
                        <div class="col-sm-10">
                            <input type="password" autocomplete="off" class="form-control" id="new_password"  name="new_password" maxlength="20" value="{{old('new_password')}}">
                        </div>
                        @if($errors->has('new_password'))
                            <div class="col-sm-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('new_password') }}</div>
                        @endif
                    </div>
                    <div class="form-group row">
                        <label for="new_confirm_password" class="col-sm-2 col-form-label">Confirm Password <span class="text-danger"> * </span></label>
                        <div class="col-sm-10">
                            <input type="password" autocomplete="off" class="form-control" id="new_confirm_password"  name="new_confirm_password" maxlength="20" value="{{old('new_confirm_password')}}">
                        </div>
                        @if($errors->has('new_confirm_password'))
                            <div class="col-sm-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('new_confirm_password') }}</div>
                        @endif
                    </div>
                    <div class="form-group row" style="justify-content: flex-end;">
                        <div class="offset-sm-2 col-sm-10 d-flex justify-content-between">
                            <a href="{{ route('calendar.show') }}" class="btn btn-secondary" style="margin-right: 10px;">Cancel
                            </a>
                            <input type="submit" class="btn btn-primary" value="Change Password" style="margin-right: 20px;">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>