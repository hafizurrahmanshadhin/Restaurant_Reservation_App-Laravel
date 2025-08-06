@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Create Post')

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
                                Create Post
                            </h6>
                            <a href="{{ route('post.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-xxl-12">
                                    <form action="{{ route('post.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        {{-- Post Title Start --}}
                                        <div class="mb-3 row">
                                            <label for="post_title"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Title
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="post_title" class="form-control" id="post_title"
                                                    placeholder="Enter Post Title"
                                                    value="{{ old('post_title', $post->post_title) }}">
                                                @error('post_title')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Post Title End --}}

                                        {{-- Post Description Part --}}
                                        <div class="mb-3 row">
                                            <label for="description"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Description
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="description" class="form-control" id="description" placeholder="Enter Post Description">{{ old('description', $post->description) }}</textarea>
                                                @error('description')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- Post Description End --}}

                                        {{-- Image Part Start --}}

                                        <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Thumbnail Image
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input name="post_thumbnail_image" class="fileUp fileup-sm dropify"
                                                    data-default-file="{{ old('post_thumbnail_image', isset($post) ? asset($post->post_thumbnail_image) : asset('images/default.jpg')) }}"
                                                    type="file" accept=".jpg, .png, image/jpeg, image/png" multiple>
                                                @error('post_thumbnail_image')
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

                                        {{-- Video Part Start --}}
                                        {{-- <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Thumbnail Video
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input id="post_video" name="post_video" class="fileUp fileup-sm"
                                                    type="file" accept=".mp4, .mov, .avi, .mkv">
                                                @error('post_video')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended formats: mp4, mov, avi, mkv.
                                                </div>
                                                <video id="video_preview" controls
                                                    style="display:none; width: 100%; margin-top: 10px;">
                                                    <source id="video_source" src="" type="">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                        </div> --}}
                                        {{-- <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Thumbnail Video
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input id="post_video" name="post_video" class="fileUp fileup-sm"
                                                    type="file" accept=".mp4, .mov, .avi, .mkv">
                                                @error('post_video')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended formats: mp4, mov, avi, mkv.
                                                </div>
                                                <video id="video_preview" controls
                                                    style="width: 100%; margin-top: 10px; {{ $post->post_video ? 'display:block;' : 'display:none;' }}">
                                                    <source id="video_source"
                                                        src="{{ $post->post_video ? asset('videos/' . $post->post_video) : '' }}"
                                                        type="">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                        </div> --}}
                                        <div class="mb-3 row">
                                            <label
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">
                                                Thumbnail Video
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input id="post_video" name="post_video" class="fileUp fileup-sm"
                                                    type="file" accept=".mp4, .mov, .avi, .mkv">
                                                @error('post_video')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                                <div class="mt-1 text-primary small">
                                                    Recommended formats: mp4, mov, avi, mkv.
                                                </div>
                                                <video id="video_preview" controls
                                                    style="width: 100%; margin-top: 10px; {{ $post->post_video ? 'display:block;' : 'display:none;' }}">
                                                    <source id="video_source"
                                                        src="{{ $post->post_video ? asset( $post->post_video) : '' }}"
                                                        type="{{ $post->post_video ? 'video/mp4' : '' }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                        </div>

                                        {{-- Video Part End --}}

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
    {{-- <script>
        document.getElementById('post_thumbnail_image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                const imagePreview = document.getElementById('image_preview');
                imagePreview.src = url;
                imagePreview.style.display = 'block';
            }
        });
    </script> --}}
    <script>
        // document.getElementById('post_video').addEventListener('change', function(event) {
        //     const file = event.target.files[0];
        //     if (file) {
        //         const url = URL.createObjectURL(file);
        //         const videoPreview = document.getElementById('video_preview');
        //         const videoSource = document.getElementById('video_source');
        //         videoSource.src = url;
        //         videoSource.type = file.type;
        //         videoPreview.style.display = 'block';
        //         videoPreview.load();
        //     }
        // });
        document.getElementById('post_video').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                const videoPreview = document.getElementById('video_preview');
                const videoSource = document.getElementById('video_source');
                videoSource.src = url;
                videoSource.type = file.type;
                videoPreview.style.display = 'block';
                videoPreview.load();
            }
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
