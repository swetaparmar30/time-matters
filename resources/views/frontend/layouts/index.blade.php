<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (Request::is('/'))
        <title>@yield('title', 'Time Master')</title>
    @else
        <title>@yield('title', 'Time Master')| Clark and Sons</title>
    @endif



    <meta name="description" content="@yield('description', ' ')" />
    <meta name="keywords" content="@yield('keywords', ' ')">




    <!-- End Google Tag Manager -->

    @if (Request::is('thank-you'))
        <meta name="robots" content="noindex">
    @else
        <meta name="robots" content="noindex, nofollow">
    @endif



    {{--     
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/main.css') }}?v=0..1">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/about.css') }}?v=0.0.1">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/homepage.css') }}?v=0.0.1">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/header-footer.css') }}?v=0.0.1"> --}}



    <!--  Google font cdn -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="{{ asset('front-assets/src/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/owl.theme.default.min.css') }}">


    <!------------- All css ---------------------------------->
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/custom_container.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/header-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/src/css/service-page.css') }}">


</head>

<body>


    @include('frontend.layouts.header')
    @yield('content')
    @include('frontend.layouts.footer')


    <script src="{{ asset('front-assets/src/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('front-assets/src/js/vendor/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front-assets/src/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front-assets/src/js/vendor/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front-assets/src/js/vendor/magnific-popup.min.js') }}"></script>


    <script src="{{ asset('front-assets/src/js/script.js') }}"></script>




    @yield('script')









</body>

</html>
