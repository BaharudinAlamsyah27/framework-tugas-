<!doctype html>
<html lang="en">

<head>
    @extends('admin.layout.head')
</head>

<body>
    <!--start wrapper-->
    <div class="wrapper">
        @extends('admin.layout.header')

        @extends('admin.layout.sidebar')

        <!--start Main content-->
        @yield('content')
        <!--end Main content-->

        <!--start overlay-->
        <div class="overlay nav-toggle-icon"></div>
        <!--end overlay-->

        <!--Start Back To Top Button-->
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->

        @extends('admin.layout.switcher')

    </div>
    <!--end wrapper-->


    @extends('admin.layout.script')


</body>

</html>