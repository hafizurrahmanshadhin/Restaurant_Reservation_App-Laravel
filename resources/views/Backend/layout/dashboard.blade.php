@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Dashboard')

{{-- Push Style --}}
@push('style')
    <style>
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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
                    <!-- Start header banner -->
                    <!-- End /. header banner -->
                    <div class="row g-3 mb-3">

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">
                                            Total Category
                                        </div>
                                        <h3 class="fw-semi-bold mb-0" id="total_news_count">{{$category}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('Backend/dashboard/assets/dist/img/graph-v1.png') }}" alt>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">
                                            Total Province
                                        </div>
                                        <h3 class="fw-semi-bold mb-0">{{$province}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('Backend/dashboard/assets/dist/img/degrees.png') }}" alt>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">Total Event</div>
                                        <h3 class="fw-semi-bold mb-0">{{$event}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('Backend/dashboard/assets/dist/img/sales-performance-v2.png') }}"
                                            alt>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">Total Event Booked</div>
                                        <h3 class="fw-semi-bold mb-0">{{$eventbook}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('Backend/dashboard/assets/dist/img/graph-v1.png') }}" alt>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">
                                            Total Advertisemen
                                        </div>
                                        <h3 class="fw-semi-bold mb-0" id="total_news_count">{{$advertisemen}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fa-regular fa-map" style="font-size: 50px; color: red;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">
                                            Total Report
                                        </div>
                                        <h3 class="fw-semi-bold mb-0">{{$report}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fa-regular fa-file" style="font-size: 50px; color: red;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 text-muted">Total User</div>
                                        <h3 class="fw-semi-bold mb-0">{{$user}}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fa-regular fa-user" style="font-size: 50px; color: red;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>



                    <!-- End /. statistics -->
                    <div class="card">
                        <div class="card-header position-relative">
                            <h6 class="fs-17 fw-semi-bold my-1">Recent News</h6>
                        </div>
                        <div class="card-body">
                            <div id="user-flow-chart"></div>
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


    <!-- Modal -->
    <div class="modal fade" id="dataGetModal" tabindex="-1" aria-labelledby="dataGetModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="dataGetModalLabel">Select Filter Option</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="apilink">

                    </div>
                    <div class="mb-3">
                        <input type="search" class="form-control" placeholder="search...." id="multi-search">
                    </div>

                    <div class="mb-3">
                        <select class="form-select" id="category_multiselect" data-placeholder="Select categories..."
                            multiple>

                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select" id="language_multiselect" data-placeholder="Select languages..."
                            multiple>

                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="fetch_news_data" type="button" class="btn btn-primary">Save changes</button>
                    <button class="btn btn-primary" id="loadingSpinner2" type="button" disabled style="display: none">
                        <span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!----Single modal--->
    <div class="modal fade" id="SingleDataGetModal" tabindex="-1" aria-labelledby="dataGetModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="dataGetModalLabel">Select Filter Option</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="apilink">

                    </div>

                    <div class="mb-3">
                        <input type="search" class="form-control" placeholder="search...." id="single-search">
                    </div>
                    <div class="mb-3">
                        <select class="form-select" id="country_select">
                            <option value="">Select country</option>

                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select" id="category_select">
                            <option value="">Select Category</option>

                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select" id="language_select">
                            <option value="">Select Language</option>

                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="fetch_single_news" type="button" class="btn btn-primary">Save changes</button>
                    <button class="btn btn-primary" id="loadingSpinner" type="button" disabled style="display: none">
                        <span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Push Script --}}
@push('script')
    <!-- Include the plugin's CSS and JS: -->
    <link rel="stylesheet" href="{{ asset('Backend/js/popper.js') }}">
    <link rel="stylesheet" href="{{ asset('Backend/js/bootstrap-multiselect.js') }}">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var userCounts = @json($userCounts);
        var months = Object.keys(userCounts).map(function(key) {
            return new Date(0, key - 1).toLocaleString('en', { month: 'short' });
        });
        var counts = Object.values(userCounts);

        var options = {
            chart: {
                type: 'line',
                height: 350
            },
            series: [{
                name: 'Users',
                data: counts
            }],
            xaxis: {
                categories: months
            }
        };

        var chart = new ApexCharts(document.querySelector("#user-flow-chart"), options);
        chart.render();
    </script>
@endpush
