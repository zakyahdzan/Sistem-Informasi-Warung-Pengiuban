<!DOCTYPE html>
<html lang="en" style="background-color: #6DABE4;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <!-- Font Icon -->
    <link rel="stylesheet" href="{{ asset('assets/auth/fonts/material-icon/css/material-design-iconic-font.min.css') }}">

    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('assets/auth/css/style.css') }}">
</head>

<body>
        @yield('content')
    

    <!-- JS -->
    <script src="{{ asset('assets/auth/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/auth/js/main.js') }}"></script>
</body>

</html>
