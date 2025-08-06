<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}" />

    @php
        $setting = App\Models\Setting::first();
    @endphp
    @if ($setting != null)
        {{-- Dynamic Fav Icon --}}
        <link rel="shortcut icon" href="{{ $setting->favicon }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('Backend/images/favicon.png') }}" type="image/x-icon">
    @endif

    <title>@yield('title')</title>
    @include('Backend.partials.style')
</head>

<body class="fixed sidebar-mini">


    <div class="wrapper">
        <!-- Sidebar  -->
        @include('Backend.partials.navbar')
        <!-- Page Content  -->
        @yield('content')
        <!--/.wrapper-->
    </div>


    @include('Backend.partials.script')
</body>

</html>
