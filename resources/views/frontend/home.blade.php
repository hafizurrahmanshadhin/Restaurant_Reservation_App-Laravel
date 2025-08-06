<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Event APP</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <link href="{{ asset('Backend/dashboard/assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Styles -->
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        img {
            max-width: 100%;
            height: 100vh;
            width: 100vw;
            object-fit: cover;
        }
    </style>
</head>

<body class="antialiased">
    @auth

        <div class="text-end position-fixed p-3 d-flex flex-column align-items-end">
            <div class="d-flex mb-2">
                <a class="btn btn-danger fw-bold me-2" href="{{ route('dashboard') }}">
                    Dashboard <i class="fas fa-tachometer-alt"></i>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger px-5">Log Out <i
                            class="fa-solid fa-right-from-bracket"></i></button>
                </form>
            </div>
        </div>
    @else
        <div class="text-end position-fixed p-3">
            <a class="btn btn-warning fw-bold px-4" href="{{ route('login') }}">Login</a>
        </div>

    @endauth
    <div
        class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
        <img src="{{ asset('images/home_page_bg.png') }}" alt="" />
    </div>
</body>

</html>
