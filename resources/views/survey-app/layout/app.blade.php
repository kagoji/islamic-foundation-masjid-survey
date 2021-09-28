<!DOCTYPE html>
<!--[if IE 8]><html class="ie8 no-js" lang="en"><![endif]-->
<!--[if IE 9]><html class="ie9 no-js" lang="en"><![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
    <!--<![endif]-->
    <!-- start: HEAD -->
    <head>
        <title>{{isset($page_title) ? $page_title : ''}} | IslamicFoundation </title>
        <!-- start: META -->
        <meta charset="utf-8" />
        <!--[if IE]><meta http-equiv='X-UA-Compatible' content="IE=edge,IE=9,IE=8,chrome=1" /><![endif]-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <meta content="" name="description" />
        <meta content="" name="author" />
        <!-- end: META -->
        <!-- start: MAIN CSS -->
        <link rel="stylesheet" href="{{ asset('survey-app/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('survey-app/css/font-awesome.css') }}">
        <link rel="stylesheet" href="{{ asset('survey-app/fonts/stylesheet.css') }}">
        <link rel="stylesheet" href="{{ asset('survey-app/css/style.css') }}">

        <!-- end: MAIN CSS -->

        @yield('Css')

    </head>
    <!-- end: HEAD -->
    <!-- start: BODY -->
    <body>
            <!-- start: PAGE CONTENT -->
            @yield('content')
            <!-- end: PAGE CONTENT-->
            <!-- start: MAIN JAVASCRIPTS -->
            <script src="{{ asset('survey-app/js/jquery-3.2.1.slim.min.js') }}"></script>
            <script src="{{ asset('survey-app/js/popper.min.js') }}"></script>
            <script src="{{ asset('survey-app/js/bootstrap.min.js') }}"></script>
            <script src="{{ asset('survey-app/js/jquery.min.js') }}"></script>
            <script src="{{ asset('survey-app/js/main.js') }}"></script>
            <!-- end: MAIN JAVASCRIPTS -->



            <input type="hidden" class="site_url" value="{{url('/')}}">
            <input type="hidden" class="site_prefix" value="{{Request()->route()->getPrefix()}}">


            @yield('JScript')
    </body>
    <!-- end: BODY -->
</html>
