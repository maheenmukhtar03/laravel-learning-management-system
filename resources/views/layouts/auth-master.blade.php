<!DOCTYPE html>
<html lang="en">
<head>
    @include('includes.head')
</head>

<body class="hold-transition register-page">
    @include('includes.partials.messages')
    @yield('content')
       
    <!-- REQUIRED SCRIPTS -->
    @include('includes.script')

</body>
</html>
