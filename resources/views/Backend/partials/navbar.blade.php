<!-- Sidebar  -->
<nav class="sidebar">
    <div class="sidebar-header" style="display:flex; justify-content:center;">
        <a href="" class="sidebar-brand">
            @php
                $setting = App\Models\Setting::first();
            @endphp
            <img class="sidebar-brand_icon" style="width: 50px; height: 50px; filter: drop-shadow(2px 4px 6px black);"
                src="{{ asset('Backend/images/logo_.png') }}"
                alt>
        </a>
    </div>
    <!--/.sidebar header-->
    <div class="sidebar-body">
        <nav class="sidebar-nav">
            <ul class="metismenu">
                <li class="nav-label">
                    <span class="nav-label_text">Main Menu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                        class="bi bi-three-dots nav-label_ellipsis m-auto" viewBox="0 0 16 16">
                        <path
                            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3" />
                    </svg>
                </li>
                <li class="{{ request()->routeIs('dashboard') ? 'mm-active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-speedometer" viewBox="0 0 16 16">
                            <path
                                d="M8 2a.5.5 0 0 1 .5.5V4a.5.5 0 0 1-1 0V2.5A.5.5 0 0 1 8 2M3.732 3.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 8a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 8m9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5m.754-4.246a.389.389 0 0 0-.527-.02L7.547 7.31A.91.91 0 1 0 8.85 8.569l3.434-4.297a.389.389 0 0 0-.029-.518z" />
                            <path fill-rule="evenodd"
                                d="M6.664 15.889A8 8 0 1 1 9.336.11a8 8 0 0 1-2.672 15.78zm-4.665-4.283A11.945 11.945 0 0 1 8 10c2.186 0 4.236.585 6.001 1.606a7 7 0 1 0-12.002 0z" />
                        </svg>
                        <span class="ms-2">Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('approval-request.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('approval-request.index') }}">
                        <i class="fas fa-check-circle"></i>
                        <span class="ms-2">Approval Request</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('category.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('category.index') }}">
                        <i class="fas fa-th-large"></i>
                        <span class="ms-2">Categories</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('province.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('province.index') }}">
                        <i class="fas fa-map-marked-alt"></i>
                        <span class="ms-2">Province</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs(['event.index','event.create','event.edit']) ? 'mm-active' : '' }}">
                    <a href="{{ route('event.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="ms-2">Event</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('event.booking.index') ? 'mm-active' : '' }}">
                    <a href="{{ route('event.booking.index') }}">
                        <i class="fas fa-book"></i>
                        <span class="ms-2">Event Bookings</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('advertise.index') ? 'mm-active' : '' }}">
                    <a href="{{ route('advertise.index') }}">
                        <i class="fas fa-bullhorn"></i>
                        <span class="ms-2">Advertise</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.report.get') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.report.get') }}">
                        <i class="fas fa-flag"></i>
                        <span class="ms-2">Report List</span>
                    </a>
                </li>




                <li class="{{ request()->routeIs('admin.edit.profile*') ? 'mm-active' : '' }}">
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-clipboard2-plus" viewBox="0 0 16 16">
                            <path
                                d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z" />
                            <path
                                d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z" />
                            <path
                                d="M8.5 6.5a.5.5 0 0 0-1 0V8H6a.5.5 0 0 0 0 1h1.5v1.5a.5.5 0 0 0 1 0V9H10a.5.5 0 0 0 0-1H8.5z" />
                        </svg>
                        <span class="ms-2">Edit Profile</span>
                    </a>
                </li>



                <li  class="nav-label mt-5">
                    <span class="nav-label_text">Main Menu</span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf

                        <button class="dropdown-item text-danger fw-bold" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                                <path fill-rule="evenodd"
                                    d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z" />
                            </svg> &nbsp; &nbsp; Sign Out
                        </button>

                    </form>
                </li>
            </ul>
        </nav>

    </div><!-- sidebar-body -->
</nav>
<!-- Page Content  -->
