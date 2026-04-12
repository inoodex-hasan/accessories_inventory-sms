<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none">

@include('frontend.layouts.head')
@stack('styles')

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        @include('frontend.layouts.header')

        @include('frontend.layouts.sidebar')
        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content container-fluid " style="margin:0; padding-bottom:0; ">
                <!-- Page Header -->

                <!-- /Page Header -->

                <!-- Alerts -->
                @include('layouts.flash-message')


                <!-- /Alerts -->
            </div>
            @yield('content')
        </div>
        <!-- /Page Wrapper -->

    </div>
    <!-- /Main Wrapper -->


    @include('frontend.layouts.right_sidebar')

    <!-- jQuery -->
    <script src="{{ asset('assets') }}/js/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets') }}/js/bootstrap.bundle.min.js"></script>

    <!-- Feather Icon JS -->
    <script src="{{ asset('assets') }}/js/feather.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="{{ asset('assets') }}/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Chart JS -->
    <script src="{{ asset('assets') }}/plugins/apexchart/apexcharts.min.js"></script>
    <script src="{{ asset('assets') }}/plugins/apexchart/chart-data.js"></script>

    <!-- Theme Settings JS -->
    <script src="{{ asset('assets') }}/js/theme-settings.js"></script>
    <script src="{{ asset('assets') }}/js/greedynav.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets') }}/js/script.js"></script>

    <script src="{{ asset('assets') }}/js/rocket-loader.min.js" defer></script>
    @stack('scripts')
</body>


</html>
