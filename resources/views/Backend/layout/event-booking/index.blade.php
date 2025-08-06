@extends('Backend.layout')
{{-- Title --}}
@section('title', 'Event List')

{{-- Push Style --}}
@push('style')
    <link href="{{ asset('Backend/plugins/DataTable/css/jquery.dataTables.min.css') }}">
    <link href="{{ asset('Backend/plugins/DataTable/css/buttons.dataTables.min.css') }}">
    <link href="{{ asset('Backend/css/filter-modal.css') }}" rel="stylesheet" />
    <style>


.qrcode-list-wrapper{
    width: 50px;
    height: 50px;
}

.qrcode-list-wrapper svg{
    width: 100%;
    height: 100%;
}

.list-button{
    width: 40px;
}
.list-button svg{
    width: 100%;
    height: 100%;
    color: white;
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
                                Event List
                            </h6>
                            <a href="{{ route('event.create') }}" class="btn btn-primary float-end btn-sm">Add New</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-table" class="table table-borderless text-nowrap event-list">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div id="sl">
                                                    SL
                                                </div>
                                            </th>
                                            <th>
                                                Event
                                            </th>
                                            <th>
                                                User
                                            </th>
                                            <th>
                                                Booking
                                            </th>
                                            <th>Qr Code</th>
                                            <th> PDF </th>
                                            <th> Instagram </th>
                                            <th> Tiktok </th>
                                            <th> Youtube </th>
                                            <th>
                                                 Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <div class="modal-overlay"></div>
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
    {{-- Datatable --}}
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/jquery.dataTables.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/dataTables.bootstrap5.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/dataTables.buttons.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/buttons.flash.min.js') }}"
        type="text/javascript"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/jszip.min.js') }}" type="text/javascript">
    </script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/pdfmake.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/vfs_fonts.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/buttons.print.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Backend/plugins/DataTable/js/dataTables.responsive.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            var searchable = [];
            var selectable = [];
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                }
            });
            let dTable = $('#data-table').DataTable({
                order: [],
                lengthMenu: [
                    [25, 50, 100, 200, 500, -1],
                    [25, 50, 100, 200, 500, "All"]
                ],
                processing: true,
                responsive: false,
                serverSide: true,

                language: {
                    processing: '<i class="ace-icon d-none fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;"></i>'
                },

                scroller: {
                    loadingIndicator: false
                },
                pagingType: "full_numbers",
                dom: "<'row'<'col-sm-2'l><'col-sm-7 text-center'B><'col-sm-3'f>>tipr",
                ajax: {
                    url: "{{ route('event.booking.index') }}",
                    type: "get",
                    data: function(d) {
                        d.sl = $('#slFilter').val();
                        d.title = $('#titleFilter').val();
                        d.status = $('#statusFilter').val();
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'event.event_name',
                        name: 'event.event_name',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'user.first_name',
                        name: 'user.first_name',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'event_booking_date_time',
                        name: 'event_booking_date_time',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'event_qr_code',
                        name: 'event_qr_code',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'event_book_invitation_pdf',
                        name: 'event_book_invitation_pdf',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'instagram_link',
                        name: 'instagram_link',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'tiktok_link',
                        name: 'tiktok_link',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'youtube_link',
                        name: 'youtube_link',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: true
                    },

                ],
            });

            dTable.buttons().container().appendTo('#file_exports');

            new DataTable('#example', {
                responsive: false
            });           

        });

        // delete Confirm
        function showDeleteConfirm(id) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteItem(id);
                }
            });
        };


        // Delete Button
        function deleteItem(id) {
            var url = '{{ route('event.destroy', ':id') }}';
            $.ajax({
                type: "DELETE",
                url: url.replace(':id', id),
                success: function(resp) {
                    console.log(resp);
                    // Reloade DataTable
                    $('#data-table').DataTable().ajax.reload();
                    if (resp.success === true) {
                        // show toast message
                        toastr.success(resp.message);

                    } else if (resp.errors) {
                        toastr.error(resp.errors[0]);
                    } else {
                        toastr.error(resp.message);
                    }
                }, // success end
                error: function(error) {
                    // location.reload();
                } // Error
            })
        }


        // Status Change Confirm Alert
        function showStatusChangeAlert(id) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to update the status?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    statusChange(id);
                }
            });
        }

        // Status Change
        function statusChange(id) {
            var url = '{{ route('event.status', ':id') }}';
            $.ajax({
                type: "GET",
                url: url.replace(':id', id),
                success: function(resp) {
                    console.log(resp);
                    // Reloade DataTable
                    $('#data-table').DataTable().ajax.reload();
                    if (resp.success === true) {
                        // show toast message
                        toastr.success(resp.message);
                    } else if (resp.errors) {
                        toastr.error(resp.errors[0]);
                    } else {
                        toastr.error(resp.message);
                    }
                }, // success end
                error: function(error) {
                    // location.reload();
                } // Error
            })
        }
    </script>
@endpush
