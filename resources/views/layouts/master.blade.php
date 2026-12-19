<!DOCTYPE html>
<html lang="en">

<head>
    @include('includes.head')
</head>

<body class="layout-top-nav ">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
                @include('includes.navbar')
        </nav>
        <!-- /.navbar -->

        <!-- Content Wrapper. Contains page content -->
        <div class="container-fluid " style="background: #f6f5f3;">
            <!-- <div class="row "> -->
                <div class="d-flex">
                @auth
                    @if (Auth::user()->hasRole(config('constants.roles.admin')))
                        @include('includes.admin-sidebar')
                    @endif
                @endauth
                <div class="inner-wrapper flex-fill m-0 m-sm-0 m-md-3 m-lg-3 ">
                <!-- <div class="inner-wrapper"> -->

                    <div class="loader" style="display: none;"></div>
                    @include('includes.partials.messages')
                    <!-- <div class="inner-wrapper-content bg-white h-100 my-3 mx-3 p-3 br-10 "> -->
                    <div class="inner-wrapper-content bg-white h-100 p-3 br-10 ">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-wrapper -->

        <!-- Main Footer -->
        <footer class="main-footer p-0">
            @include('includes.footer')
        </footer>
        <!--/Main Footer -->

    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    @include('includes.script')

</body>

</html>