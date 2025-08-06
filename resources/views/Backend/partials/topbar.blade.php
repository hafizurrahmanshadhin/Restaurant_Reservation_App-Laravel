@php

    use App\Models\User;
    use Illuminate\Support\Facades\Auth;

    $admin = Auth::user();


    if ($admin && $admin->role === 'admin') {

        $notifications = $admin->notifications;

    }

@endphp
<style>
    .dropdown-menu {
        max-height: 300px;
        overflow-y: auto;
    }

    .notification-item {
        white-space: normal;
    }

    .bell--icon {
        background: white;
        padding: 3px 8px 3px 8px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }

    .bell--icon i {
        font-size: 22px;
        color: blue;
        transition: all .3s ease-in-out;
    }

    .bell--icon i:hover {
        color: black;
    }

    .drop--custom {
        padding: 10px !important;
    }

    .drop--custom li {
        padding: 10px 2px 10px 2px;
        border-radius: 10px;
        margin-top: 10px;
    }

    .bell--icon .badge {
        position: absolute;
        top: -10px;
        /* Adjust to move the badge higher */
        right: -10px;
        /* Adjust to move the badge to the right */
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 3px 7px;
        font-size: 12px;
    }
</style>

<nav class="navbar-custom-menu navbar navbar-expand-xl m-0 navbar-transfarent">

    <div class="sidebar-toggle">
        <div class="sidebar-toggle-icon" id="sidebarCollapse">
            sidebar toggle<span></span>
        </div>
    </div>
    <!--/.sidebar toggle icon-->
    <!-- Collapse -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <!-- Toggler -->
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar-collapse"
            aria-expanded="true" aria-label="Toggle navigation"><span></span> <span></span></button>
    </div>
    <div class="navbar-icon d-flex">
        <ul class="navbar-nav flex-row align-items-center">
            <li class="nav-item">
                <button class="nav-link light-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-brightness-high" viewBox="0 0 16 16">
                        <path
                            d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6m0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                    </svg>
                </button>
            </li>
            <div class="dropdown">
                <div class="bell--icon" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill"></i>
                     <span class="badge">{{ count($notifications) }}</span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end drop--custom" aria-labelledby="navbarDropdownMenuLink">
                    @forelse ($notifications as $notification)
                        <li class="notification-item @if (!$notification->read_at) bg-light @endif">
                            <a class="dropdown-item" href="#">
                                @isset($notification->data['message'])
                                    <strong>{{ $notification->data['message'] }}</strong>
                                @endisset
                                <small
                                    class="text-muted d-block">{{ Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</small>
                            </a>
                        </li>
                    @empty
                        <li><a class="dropdown-item" href="#">No notifications</a></li>
                    @endforelse
                </ul>
            </div>
            <li class="nav-item dropdown user-menu user-menu-custom">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <div class="profile-element d-flex align-items-center flex-shrink-0 p-0 text-start">
                        <div class="avatar online">
                            <img src="{{ asset('Backend/dashboard/assets/dist/img/avatar/01.jpg') }}"
                                class="img-fluid rounded-circle" alt="">
                        </div>
                        <div class="profile-text">
                            <h6 class="m-0 fw-medium fs-14">{{ auth()->user()->first_name ?? 'Admin' }}</h6>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu">
                    <div class="dropdown-header d-sm-none">
                        <a href="#" class="header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                    </div>
                    <div class="user-header">
                        <div class="img-user">
                            {{-- <img src="{{ asset('Backend/dashboard/assets/dist/img/avatar/01.jpg') }}" alt=""> --}}
                            {{-- <img src="{{ auth()->user()->image ? asset(auth()->user()->image) : asset('Backend/dashboard/assets/dist/img/avatar/01.jpg') }}" alt=""> --}}
                            <img src="{{ auth()->user()->image ? asset('images/' . auth()->user()->image) : asset('Backend/dashboard/assets/dist/img/avatar/01.jpg') }}" alt="">
                        </div><!-- img-user -->
                        <h6>{{ auth()->user()->first_name ?? 'Admin' }}</h6>
                    </div><!-- user-header -->
                    <a href="" class="dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-person" viewBox="0 0 16 16">
                            <path
                                d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664z" />
                        </svg>
                        My Profile
                    </a>

                    <a href="" class="dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-pen" viewBox="0 0 16 16">
                            <path
                                d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z" />
                        </svg>
                        Edit Profile
                    </a>
                    <a href="" class="dropdown-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-gear" viewBox="0 0 16 16">
                            <path
                                d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z" />
                            <path
                                d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z" />
                        </svg>
                        Application Settings
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf

                        <button class="dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                                <path fill-rule="evenodd"
                                    d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z" />
                            </svg>
                            Sign Out</button>
                    </form>
                </div>
                <!--/.dropdown-menu -->
            </li>
        </ul>

        <!-- Notification Modal -->

    </div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars fs-18"></i>
    </button>
</nav>
