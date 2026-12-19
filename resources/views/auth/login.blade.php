@extends('layouts.auth-master')
@section('title', 'Login')
@section('content')
<div class="login-box">
    <!-- /.login-logo -->
    <div class="logo-section w-50 mx-auto my-5">
        <img class="img-fluid" src="/assets/images/acme-logo.png" alt="logo-acme" srcset="">
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-center">Sign In</h4>
            <p class="font-weight-normal text-center">Login to start your session</p>

            <form id="loginForm" action="{{ route('login.perform') }}" method="post" >
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Employee Id" name="employee_id" form="loginForm">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                @if ($errors->has('employee_id'))
                <span class="text-danger text-left">{{ $errors->first('employee_id') }}</span>
                @endif
                <div class="input-group mt-3">
                    <input type="password" class="form-control" name="password" placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                @if ($errors->has('password'))
                <span class="text-danger text-left">{{ $errors->first('password') }}</span>
                @endif
                <div class="row my-1">
                    <div class="col-12">
                        <div class="icheck-primary d-flex align-items-center justify-content-end">
                            <input type="checkbox" name="remember" value="1" checked>
                            <small for="text-muted">
                                Remember Me
                            </small>
                        </div>
                    </div>
                </div>
                <div class="row my-3">
                    <!-- /.col -->
                    <div class="col-12">
                        <button type="submit" autofocus class="btn btn-block acme-green-bg text-white border-0 ">Sign
                            In</button>
                    </div>
                    <!-- /.col -->
                </div>
                <div class="form-group row" style="text-align: right;">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <small class="text-muted">
                                <a href="{{ route('forget.password.get') }}">Forgot Password?</a>
                            </small>
                        </div>
                    </div>
                </div>




            </form>


        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
<!-- /.login-box -->
@endsection