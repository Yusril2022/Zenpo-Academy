<!doctype html>
<html lang="en">

<head>
    @include('backend.section.link')
    <title>LMS - Student Dashboard</title>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">

        <!--sidebar wrapper -->
        @include('backend.user.sidebar') <!-- Change to user sidebar -->

        <!--start header -->
        @include('backend.user.header') <!-- Change to user header -->

        <!--start page wrapper -->
        <div class="page-wrapper">

            @yield('content')

        </div>
        <!--end page wrapper -->

       @include('backend.section.footer')

    </div>
    <!--end wrapper-->

    <!-- Bootstrap JS -->
    @include('backend.section.script')

</body>

</html>
