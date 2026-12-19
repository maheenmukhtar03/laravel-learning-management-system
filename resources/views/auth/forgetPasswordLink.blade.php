@extends('layouts.auth-master')
 @section('title', 'Reset Password')
@section('content')
<div class="login-box forgetpassword-box">
  <div class="card card-outline card-primary">
   
        <div class="card">
          <div class="card-header">Reset Password</div>
          <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger">
              <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            @endif
            <form action="{{ route('reset.password.post') }}" method="POST">
              @csrf
              <input type="hidden" name="token" value="{{ $token }}">
              <div class="form-group row">
                <label for="password" class="col-md-4 col-form-label text-md-right">Password</label>
                <div class="col-md-6">
                  <input type="password" id="password" class="form-control" name="password" required autofocus>
                </div>
              </div>
              <div class="form-group row">
                <label for="password_confirmation" class="col-md-4 col-form-label text-md-right">Confirm Password</label>
                <div class="col-md-6">
                  <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" required>
                </div>
              </div>
              <div class="col-md-6 offset-md-4">
                <button type="submit" class="btn btn-primary">
                  Reset Password
                </button>
              </div>
            </form>
          </div>
        </div>
      
  </div>
</div>
@endsection
