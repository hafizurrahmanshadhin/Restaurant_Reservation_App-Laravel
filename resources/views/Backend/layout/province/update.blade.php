@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Edit Province')

{{-- Push Style --}}
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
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
                                Edit Province
                            </h6>
                            <a href="{{ route('province.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-xxl-12">
                                    <form action="{{ route('province.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $province->id }}">
                                        <div class="mb-3 row">
                                            <label for="applicationTitle"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">
                                                Title
                                            </label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="title" class="form-control"
                                                    id="applicationTitle" placeholder="Enter province Title" value="{{ $province->name }}">
                                                @error('title')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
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
   
@endpush
