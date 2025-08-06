@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Your Profile')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }

        .profile-image-upload {
            width: 144px;
            position: absolute;
            bottom: 47px;
            right: 44%;
            border-radius: 50%;
            overflow: hidden;
            height: 146px;
            object-fit: cover;
        }

        .profile-image-upload .dropify-wrapper {
            width: 200px;
        }

        .dropify-wrapper .dropify-preview {
            display: none;
            position: absolute;
            z-index: 1;
            padding: 0px;
            width: 100%;
            height: 120%;
            top: -11px !important;
            right: 0;
            bottom: 0;
            left: 0;
            overflow: hidden;
            text-align: center;
        }

        .dropify-wrapper .dropify-preview .dropify-render img {
            top: 38%;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="main-content">
            <!-- Star navbar -->
            @include('Backend.partials.topbar')
            <!-- End /. navbar -->
            <div class="content-wrapper">
                <div class="main-content">
                    <!-- Star navbar -->
                    @include('Backend.partials.topbar')
                    <!-- End /. navbar -->
                    <div class="body-content">
                        <div class="decoration blur-2"></div>
                        <div class="decoration blur-3"></div>
                        <div class="container-xxl">
                            <form action="{{ route('admin.edit.profile.update') }}" method="POST"
                                enctype="multipart/form-data">
                                <!-- Start Page Header -->
                                <div class="card mb-3 p-3">
                                    <!-- Profile Cover -->
                                    <div class="profile-cover">
                                        <div class="profile-cover-img-wrapper">
                                            <input name="cover_photo" class="dropify"
                                                data-default-file="{{ auth()->user()->cover_photo != null ? asset(auth()->user()->cover_photo) : asset('Backend/dashboard/assets/dist/img/sales-performance-v2.png') }}"
                                                type="file" name="files" accept=".jpg, .png, image/jpeg, image/png"
                                                multiple>
                                            @error('cover_photo')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <div class="end-0 me-3 mt-3 position-absolute top-0" style="z-index: 121">
                                                <button type="button"
                                                    class="align-items-center btn btn-light btn-sm d-flex fw-medium gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        fill="currentColor" class="bi bi-card-image" viewBox="0 0 16 16">
                                                        <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" />
                                                        <path
                                                            d="M1.5 2A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2zm13 1a.5.5 0 0 1 .5.5v6l-3.775-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12v.54A.505.505 0 0 1 1 12.5v-9a.5.5 0 0 1 .5-.5z" />
                                                    </svg>
                                                    Upload header
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /. End Profile Cover -->
                                    <div class="text-center" style="position: relative;">
                                        <!-- Start Image -->
                                        <div class="profile-image-upload">
                                            <input name="avatar" class="dropify"
                                                data-default-file="{{ auth()->user()->avatar != null ? auth()->user()->avatar : asset('Backend/dashboard/assets/dist/img/avatar/01.jpg') }}"
                                                type="file" name="files" accept=".jpg, .png, image/jpeg, image/png"
                                                multiple>
                                            @error('avatar')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <!-- Start Title -->
                                        <h4
                                            class="align-items-center justify-content-center d-flex gap-2 mt-5 mb-2 fw-semibold">
                                            {{ auth()->user()->username }}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="currentColor" class="bi bi-patch-check-fill text-success"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                                </path>
                                            </svg>
                                        </h4>
                                    </div>
                                </div>
                                <!-- /. End Page Header -->
                                @can('profile change')
                                    <div class="card mb-4">
                                        <div class="card-header position-relative">
                                            <h6 class="fs-17 fw-semi-bold mb-0">Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-4">
                                                <div class="col-sm-6 col-lg-4">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">User Name</label>
                                                        <input type="text" class="form-control" name="username"
                                                            placeholder="Name" value="{{ auth()->user()->username }}"
                                                            required="">
                                                        @error('username')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div class="col-sm-6 col-lg-4">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">Phone</label>
                                                        <input type="text" class="form-control" required="" name="phone"
                                                            value="{{ auth()->user()->phone }}">
                                                        @error('phone')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div class="col-lg-4">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">Email Address</label>
                                                        <input type="email" class="form-control" name="email"
                                                            placeholder="example@email.com" value="{{ auth()->user()->email }}"
                                                            required="">
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div>
                                                    <button class="btn btn-primary px-4" type="submit">Update</button>
                                                </div>
                                                <div class="col-sm-12">
                                                    <hr>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            </form>
                            @can('password change')
                                <div class="card mb-4">
                                    <div class="card-header position-relative">
                                        <h6 class="fs-17 fw-semi-bold mb-0">Change Password</h6>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('admin.change.password') }}" method="POST">
                                            @csrf
                                            <div class="row g-4">
                                                <div class="col-sm-6">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">Current Password</label>
                                                        <input type="password" name="old_password" class="form-control"
                                                            required="">
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div class="col-sm-6">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">New Password</label>
                                                        <input type="password" name="new_password" class="form-control"
                                                            required="">
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div class="col-sm-12">
                                                    <!-- start form group -->
                                                    <div class="">
                                                        <label class="required fw-medium mb-2">Confirm Password</label>
                                                        <input type="password" name="confirm_password" class="form-control"
                                                            required="">
                                                    </div>
                                                    <!-- end /. form group -->
                                                </div>
                                                <div>
                                                    <button type="submit" class="btn btn-primary px-4"> Change Password
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endcan


                        </div>
                    </div>
                    <!--/.body content-->
                </div>
                <!--/.main content-->
                @include('Backend.partials.footer')
                <!--/.footer content-->
                <div class="overlay"></div>
            </div>
        @endsection

        {{-- Push Script --}}
        @push('script')
            {{-- Dropify --}}
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
            <script>
                $(document).ready(function() {
                    $('.dropify').dropify();
                });
            </script>
        @endpush
