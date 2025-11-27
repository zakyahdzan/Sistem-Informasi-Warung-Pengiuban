<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- CSRF Token untuk AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/nucleo/css/nucleo.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" type="text/css">
    <!-- Argon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/argon.css?v=1.2.0') }}" type="text/css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.min.css" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/home/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/home/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    
    <!-- Custom Styles Stack -->
    @stack('styles')
</head>

<body>
    <!-- Include Sidebar -->
    @include('admin.layouts.side-header')
    @include('admin.layouts.side')

    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer pt-0">
        <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6">
                <div class="copyright text-center text-lg-left text-muted">
                     <a href='#' title='Admin Dashboard' target='_blank'></a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Core Scripts -->
    <script src="{{ asset('assets/admin/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets/admin/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/js-cookie/js.cookie.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery.scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/chart.js/dist/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/chart.js/dist/Chart.extension.js') }}"></script>
    <script src="{{ asset('assets/admin/js/argon.js?v=1.2.0') }}"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="{{ asset('assets/home/select2/js/select2.min.js') }}"></script>

    <!-- Global JavaScript Setup -->
    <script>
        // Setup CSRF token untuk semua AJAX request
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            // Initialize DataTables
            $('#datatable-id, #datatable-id2, #datatable-id3, #datatable-id4').DataTable();
            
            // Initialize Select2
            $('.select2').select2();
            $('.select2bs4').select2({ theme: 'bootstrap4' });
            
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    
    <!-- Custom Scripts Stack -->
    @stack('scripts')
</body>
</html>