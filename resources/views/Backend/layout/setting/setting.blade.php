@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Setting')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }
    </style>
@endpush

@section('content')

    @php
        $setting = App\Models\Setting::first();
    @endphp

    <div class="content-wrapper">
        <div class="main-content">
            <!-- Star navbar -->
            @include('Backend.partials.topbar')
            <!-- End /. navbar -->
            <div class="body-content">
                <div class="decoration blur-2"></div>
                <div class="decoration blur-3"></div>
                <div class="container-xxl">
                    <div class="card">
                        <div class="card-header position-relative">
                            <h6 class="fs-17 fw-semi-bold mb-0">Application Setting</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-10 col-xxl-10">
                                    <form action="{{ route('admin.setting.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        <div class="mb-3 row">
                                            <label for="applicationTitle"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Application
                                                Title</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="title" class="form-control"
                                                    id="applicationTitle"
                                                    value="{{ $setting ? $setting->title : 'Am_inn' }}">
                                                @error('title')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="address"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Address</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="address" class="form-control" id="address" rows="3">{{ $setting ? $setting->address : 'Example 10 Street' }}</textarea>
                                                @error('address')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="description"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Description</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="description" class="form-control" id="description" rows="3">{{ $setting ? $setting->description : 'Lorem Ipsam Doller' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="email"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Email
                                                Address</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="email" type="email" class="form-control" id="email"
                                                    value="{{ $setting ? $setting->email : 'example@aminn.com' }}">
                                                @error('email')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="phone"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Phone
                                                Number</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="phone" type="number" class="form-control" id="phone"
                                                    value="{{ $setting ? $setting->phone : '+8801 123 456' }}">
                                                @error('phone')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Favicon</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="favicon" class="fileUp fileup-sm dropify"
                                                    data-default-file="{{ asset(!empty($setting->favicon) ? $setting->favicon : 'images/default.jpg' ) }}"
                                                    type="file" name="files"
                                                    accept=".jpg, .png, image/jpeg, image/png" multiple>
                                                @error('favicon')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">Recommended to 32x32 px(jpg, jpeg,
                                                    png,
                                                    gif, ico).</div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Dashboard
                                                Logo</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="logo" class="fileUp fileup-sm dropify"
                                                    data-default-file="{{ asset(!empty($setting->logo) ? $setting->logo : 'images/default.jpg' ) }}"
                                                    type="file" name="files"
                                                    accept=".jpg, .png, image/jpeg, image/png" multiple>
                                                @error('logo')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">Recommended to 184x42 px(jpg, jpeg,
                                                    png,
                                                    gif, ico).</div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="officeTime"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Office
                                                Time</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="office_time" class="form-control" id="officeTime" rows="3">{{ $setting ? $setting->office_time : '10:00 - 18:00' }}</textarea>
                                                @error('office_time')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="footer"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Footer
                                                Text</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="footer_text" type="text" class="form-control"
                                                    id="footer"
                                                    value="{{ $setting ? $setting->footer_text : 'Copyright © 2021. All rights reserved.' }}">
                                                @error('footer_text')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-sm-12 text-center">
                                                <button type="button" class="btn btn-primary fw-semi-bold">Reset</button>
                                                <button type="submit"
                                                    class="btn btn-primary fw-semi-bold ms-1">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
    {{-- Ck Editor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/35.1.0/classic/ckeditor.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });

        ClassicEditor
            .create(document.querySelector('#description'), {
                removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle',
                    'ImageToolbar', 'ImageUpload', 'MediaEmbed'
                ],
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
