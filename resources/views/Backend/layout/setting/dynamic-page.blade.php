@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Additional Setting')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }

        .list-group-item.active {
            z-index: 2;
            color: var(--bs-list-group-active-color);
            background-color: var(--bs-primary) !important;
            border: 1px solid var(--bs-primary) !important;
            font-weight: 700;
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
                            <h6 class="fs-17 fw-semi-bold mb-0">Dynamic Page Setting</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-3 col-xxl-3">
                                    <div>
                                        <div class="list-group nav flex-column nav-pills pe-3" id="v-pills-tab"
                                             role="tablist" aria-orientation="vertical">

                                            @can('create dunamic page')
                                                <a href="{{ route('dynamic_page.create') }}"
                                                   class="list-group-item list-group-item-action {{ request()->is('admin/dynamic-page/create') ? 'active' : '' }}"
                                                   style="display: flex;justify-content: space-between;align-items: center;">
                                                    Add Dynamic Page
                                                    <span class="lnr lnr-file-add"></span>
                                                </a>
                                            @endcan
                                            @php
                                                $dynamicPages = \App\Models\DynamicPage::where('status', 1)->get();
                                            @endphp

                                            @foreach ($dynamicPages as $dynamicPage)
                                                @can('dunamic page update menu')
                                                    <a href="{{ route('dynamic_page.edit', $dynamicPage->id) }}"
                                                       class="list-group-item list-group-item-action {{ request()->is('admin/dynamic-page/update/' . $dynamicPage->id) ? 'active' : '' }}">
                                                        {{ $dynamicPage->page_title }}
                                                    </a>
                                                @endcan
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-9 col-xxl-9">
                                    <div class="tab-content">
                                        <!-- Start:Dynamic Page-Tab -->
                                        <div class="tab-pane fade {{ request()->is('admin/dynamic-page/create') ? 'show active' : '' }}">
                                            <div class="card">
                                                <div
                                                    class="card-header d-flex justify-content-between align-content-center">
                                                    <div class="d-flex align-content-center">
                                                        <strong>Create Dynamic Page</strong>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <form action="{{ route('dynamic_page.store') }}" class="password_form"
                                                          method="POST">
                                                        <div class="form-group mb-3 px-1">
                                                            <label for="title" class="form-label"><b>Page
                                                                    Title</b></label>
                                                            <input name="page_title" class="form-control" id="page_title"
                                                                   rows="10" placeholder="Enter Page Title"></input>
                                                            @error('title')
                                                            <span class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group mb-3 px-1">
                                                            <label for="page_content" class="form-label"><b>Page
                                                                    Content</b></label>
                                                            <textarea name="page_content" class="form-control" id="page_content" rows="3" placeholder="Enter Page Content"></textarea>
                                                            @error('page_content')
                                                            <span class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>

                                                        <button type="submit"
                                                                class="btn btn-primary px-4 fw-medium d-inline-flex align-items-center justify-content-center gap-1">
                                                            Update
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Dynamic Existing Pages --}}
                                        <!-- Start:Selected Dynamic Page Update Tab -->
                                        @foreach ($dynamicPages as $dynamicPage)
                                            <div class="tab-pane {{ request()->is('admin/dynamic-page/update/' . $dynamicPage->id) ? 'show active' : '' }}">
                                                <div class="card">
                                                    <div
                                                        class="card-header d-flex justify-content-between align-content-center">
                                                        <div class="d-flex align-content-center">
                                                            <strong>Update Dynamic Page</strong>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <form action="{{ route('dynamic_page.update', $dynamicPage->id) }}"
                                                              method="POST">
                                                            @csrf

                                                            <div class="form-group my-3">
                                                                <label for="page_title"><b>Page Title</b></label>
                                                                <input type="text" name="page_title" id="page_title"
                                                                       class="form-control"
                                                                       value="{{ $dynamicPage->page_title }}">
                                                                @if ($errors->has('page_title'))
                                                                    <span class="help-block text-danger">
                                                                        {{ $errors->first('page_title') }}
                                                                    </span>
                                                                @endif
                                                            </div>


                                                            <div class="form-group my-3">
                                                                <label for="terms_content"> <b>Content</b> </label>
                                                                <textarea name="page_content" class="form-control rich_text_content"
                                                                          id="dynamic_page_content_update_{{ $dynamicPage->id }}" cols="30" rows="10">{!! $dynamicPage->page_content !!}</textarea>
                                                                @if ($errors->has('page_content'))
                                                                    <span class="help-block text-danger">
                                                                        {{ $errors->first('page_content') }}
                                                                    </span>
                                                                @endif
                                                            </div>

                                                            <button type="submit"
                                                                    class="btn btn-primary px-4 fw-medium d-inline-flex align-items-center justify-content-center gap-1">
                                                                Submit
                                                            </button>

                                                            <a href="{{ route('dynamic_page.delete', $dynamicPage->id) }}"
                                                               type="button" class="btn btn-danger text-white">
                                                                Delete
                                                            </a>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <!-- End:Selected Dynamic Page Update Tab -->

                                    </div>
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
            .create(document.querySelector('#page_content'), {
                removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle',
                    'ImageToolbar', 'ImageUpload', 'MediaEmbed'
                ],
            })
            .catch(error => {
                console.error(error);
            });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.rich_text_content').forEach((editor) => {
                ClassicEditor
                    .create(editor, {
                        removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed']
                    })
                    .catch(error => {
                        console.error(error);
                    });
            });
        });
    </script>


@endpush
