<!-- Global script(used by all pages) -->
<script src="{{ asset('Backend/dashboard/assets/plugins/jQuery/jquery.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/metisMenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<!-- Third Party Scripts(used by this page) -->
<script src="{{ asset('Backend/dashboard/assets/plugins/toastr/toastr.min.js') }}"></script>
{{-- <script src="{{ asset('Backend/dashboard/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.js') }}"></script> --}}
<script src="{{ asset('Backend/dashboard/assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/jquery.counterup/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('Backend/dashboard/assets/plugins/jquery.counterup/jquery.counterup.min.js') }}"></script>
<!-- Page Scripts(used by all page) -->
<script src="{{ asset('Backend/dashboard/assets/dist/js/app.min.js') }}"></script>
<!-- Page Active Scripts(used by this page) -->
{{-- <script src="{{ asset('Backend/dashboard/assets/dist/js/dashboard.js') }}"></script> --}}

{{-- Font awesomer --}}
<script src="https://kit.fontawesome.com/374193eb96.js"></script>

<script>
    $(document).ready(function() {

        $('#WelcomePopup').modal('show');
        $('#MembsershipExpireModal').modal('show');

        toastr.options.timeOut = 1000000;
        toastr.options.positionClass = 'toast-top-right'; // Set the position to top right

        @if (Session::has('t-success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.success("{{ session('t-success') }}");
        @endif

        @if (Session::has('t-error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.error("{{ session('t-error') }}");
        @endif

        @if (Session::has('t-info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.info("{{ session('t-info') }}");
        @endif

        @if (Session::has('t-warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            };
            toastr.warning("{{ session('t-warning') }}");
        @endif
    });
</script>

<script>
    function logout(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "{{ route('logout') }}",
            success: function(data) {

                if (data.status == true) {
                    toastr.success("Logout Successfully");
                    setTimeout(function() {
                        window.location.href = "{{ url('/') }}";
                    }, 1000); // 2000 milliseconds = 2 seconds
                } else {
                    toastr.error("Something went wrong");
                }
            }
        })
    }
</script>

@stack('script')
