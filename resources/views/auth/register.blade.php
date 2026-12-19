@extends('layouts.auth-master')
@section('title', 'Register')
@section('content')
<div class="register-box">
  <div class="card card-outline card-primary">
      <div class="card-header text-center">
         <h2>Register</h2>
      </div>

      <div class="card-body">
         <p class="login-box-msg">Register a new membership</p>

         <form action="{{ route('register.perform')  }}" method="post" onkeypress="return event.keyCode != 13;">
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />   
            <div class="input-group mb-3">
               <input type="text" class="form-control" placeholder="Full name">
               <div class="input-group-append">
                  <div class="input-group-text">
                  <span class="fas fa-user"></span>
                  </div>
               </div>
            </div>
            <div class="input-group mb-3">
               <input type="text" class="form-control" name="username" placeholder="User Name">
               <div class="input-group-append">
                  <div class="input-group-text">
                  <span class="fas fa-user"></span>
                  </div>
               </div>
            </div>
            <div class="input-group mb-3">
               <input type="email" class="form-control" placeholder="Email">
               <div class="input-group-append">
                  <div class="input-group-text">
                  <span class="fas fa-envelope"></span>
                  </div>
               </div>
            </div>
            <div class="input-group mb-3">
               <input type="password" class="form-control" placeholder="Password">
               <div class="input-group-append">
                  <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                  </div>
               </div>
            </div>
            <div class="input-group mb-3">
               <input type="password" class="form-control" placeholder="Retype password">
               <div class="input-group-append">
                  <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-8">
                  &nbsp;
               </div>
               <!-- /.col -->
               <div class="col-4">
                  <button type="submit" class="btn btn-primary btn-block">Register</button>
               </div>
               <!-- /.col -->
            </div>
         </form>

         <a href="{{ route('login.show') }}" class="text-center">I already have a membership</a>
      </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->



   
@endsection
