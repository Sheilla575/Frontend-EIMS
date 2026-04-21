<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        EIMS
    </title>
    <link rel="shortcut icon" href="{{ asset('template/images/logo/icon-eims.png') }}" type="template/image/png">
    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <!-- Plugin -->
    <link rel="stylesheet" href="{{ asset('template/libs/owl.carousel/assets/owl.carousel.min.css') }}">

    <!-- APP CSS -->
    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/grid.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/responsive.css') }}">
</head>

<body class="sidebar-expand">

    <!-- SIDEBAR -->
    @include('partials.sidebar2')
    <!-- END SIDEBAR -->

    <!-- Main Header -->
    @include('partials.navbar')
    <!-- End Main Header -->

    <!-- MAIN CONTENT -->

    <div class="main">

        @yield('main')

    </div>
    <!-- END MAIN CONTENT -->

    <div class="overlay"></div>

    <!-- SCRIPT -->
    <!-- APEX CHART -->

    <script src="{{ asset('template/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/libs/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/peity/jquery.peity.min.js') }}"></script>
    <script src="{{ asset('template/libs/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/libs/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('template/libs/simplebar/simplebar.min.js') }}"></script>

    <!-- APP JS -->
    <script src="{{ asset('template/js/main.js') }}"></script>
    <script src="{{ asset('template/js/dashboard.js') }}"></script>
    <script src="{{ asset('template/js/shortcode.js') }}"></script>
    <script src="{{ asset('template/js/pages/dashboard.js') }}"></script>

</body>

</html>