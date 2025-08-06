@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Advertisement Update')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }

        .ck-editor__editable[role="textbox"] {
            min-height: 150px;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="main-content">
            <!-- Star navbar -->
            @include('Backend.partials.topbar')
            <!-- End /. navbar -->
            <div class="body-content">
                <div class="decoration blur-2"></div>
                <div class="decoration blur-3"></div>
                <div class="container-xxl">
                    <!-- End /. statistics -->
                    <div class="card">
                        <div class="card-header position-relative d-flex justify-content-between">
                            <h6 class="fs-17 fw-semi-bold my-1">
                                Update Advertise
                            </h6>
                            <a href="{{ route('advertise.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-xxl-12">
                                    <form action="{{ route('advertise.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="advertise_id" value="{{ $advertise->id }}">
                                        {{-- Post Title Start --}}
                                        <div class="mb-3 row">
                                            <label for="post_title"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Title
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="post_title" class="form-control" id="post_title"
                                                    placeholder="Enter Post Title"
                                                    value="{{ old('post_title', $advertise->post_title) }}">
                                                @error('post_title')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Post Title End --}}

                                        <div class="mb-3 row">
                                            <label for="category_id"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Category</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="category_id" id="category_id"
                                                    class="form-control @error('category_id') is-invalid @enderror">
                                                    <option value="">Select Category</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ old('category_id', $advertise->category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->categories }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Advertise Description Part --}}
                                        <div class="mb-3 row">
                                            <label for="description"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Description
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="description" class="form-control" id="description" placeholder="Enter Post Description">{{ old('description', $advertise->description) }}</textarea>
                                                @error('description')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Advertise Description End --}}

                                        {{-- Image Part Start --}}

                                        <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Thumbnail Image
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="advertisment_image" class="fileUp fileup-sm dropify"
                                                    data-default-file="{{ old('advertisment_image', isset($advertise) ? asset($advertise->advertisment_image) : asset('images/default.jpg')) }}"
                                                    type="file" accept=".jpg, .png, image/jpeg, image/png" multiple>
                                                @error('advertisment_image')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended formats: jpg, jpeg, png, gif, ico.
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Image Part End --}}


                                        <div class="row mt-4">
                                            <div class="col-sm-12 text-center">
                                                <button type="submit" class="btn btn-primary fw-semi-bold">Submit</button>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Dropify --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>

    <script src = "https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js" ></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
