<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title')</title>

<!-- Font Awesome -->
<link href="{{ asset('assets/css/all.min.css') }}" rel="stylesheet">

<!-- Theme style -->
<link href="{{ asset('assets/css/adminlte.min.css') }}" rel="stylesheet">

<!-- custom style -->
<link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">


<!-- jQuery -->
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>

<!-- summernote css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" integrity="sha512-ngQ4IGzHQ3s/Hh8kMyG4FC74wzitukRMIcTOoKT3EyzFZCILOPF0twiXOQn75eDINUfKBYmzYn2AA8DkAk8veQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- toastr css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- select2 -->
<script src="{{ asset('assets/js/select2.full.min.js')}}"></script>

<link href="{{ asset('assets/css/select2.min.css')}}" rel="stylesheet">

<link href="{{ asset('assets/css/select2-bootstrap4.min.css')}}" rel="stylesheet">


<!-- poppins cdn -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">


<!-- datetimepicker -->
<script src="{!! url('assets/js/datetimepicker/moment.min.js') !!}"></script>
<link href="{!! url('assets/css/datetimepicker/jquery.datetimepicker.min.css') !!}" rel="stylesheet" />
<script src="{!! url('assets/js/datetimepicker/jquery.datetimepicker.full.min.js') !!}"></script>

<!-- summernote js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js" integrity="sha512-ZESy0bnJYbtgTNGlAD+C2hIZCt4jKGF41T5jZnIXy4oP8CQqcrBGWyxNP16z70z/5Xy6TS/nUZ026WmvOcjNIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<!-- toastr -->

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/toastr.min.css')}}">
<script type="text/javascript" src="{{ asset('assets/js/toastr.min.js')}}"></script>




