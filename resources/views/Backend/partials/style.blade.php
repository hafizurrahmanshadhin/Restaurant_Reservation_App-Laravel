
<!-- Global Styles(used by all pages) -->
<link href="{{ asset('Backend/dashboard/assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('Backend/dashboard/assets/plugins/metisMenu/metisMenu.min.css') }}" rel="stylesheet">
<link href="{{ asset('Backend/dashboard/assets/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet">
<!-- Third party Styles(used by this page) -->
<link href="{{ asset('Backend/dashboard/assets/plugins/toastr/toastr.css') }}" rel="stylesheet">
<link href="{{ asset('Backend/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
<!-- App css -->
<link href="{{ asset('Backend/dashboard/assets/dist/css/app.min.css') }}" rel="stylesheet">
<!-- Start Your Custom Style Now -->
<link href="{{ asset('Backend/dashboard/assets/dist/css/style.css') }}" rel="stylesheet">

<!-- Option 1: Include in HTML -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
<style>
    .sidebar-nav ul li a:hover svg path {
        fill: var(--bs-primary) !important;
    }

    .sidebar-nav ul li a svg path {
        transition: all .2s ease-in-out;
    }
</style>

@stack('style')
