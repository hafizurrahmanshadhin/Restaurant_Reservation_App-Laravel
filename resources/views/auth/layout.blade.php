<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}" />

    @php
        $setting = null;
    @endphp
    @if ($setting != null)
        {{-- Dynamic Fav Icon --}}
        <link rel="shortcut icon" href="{{ $setting->favicon }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('Backend/images/favicon.png') }}" type="image/x-icon">
    @endif

    <title>@yield('title')</title>
    @include('Backend.partials.style')
    <style>
        .main-wrapper {
            background-size: cover;
            width: 100%;
            height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;

            background-color: #0065ff;
        }
        .card-header{
            color: #0065ff;
            font-size: 20px; 
            font-weight: 800;
        }
    </style>
</head>

<body class="fixed sidebar-mini">
    <div class="main-wrapper" style="">
        <div class="wrapper">
            <!-- Page Content  -->
            @yield('content')
            <!--/.wrapper-->
        </div>
    </div>
    
    @include('Backend.partials.script')
</body>

</html>
