<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="UberPay">
    <meta name="author" content="Mohamad Reza Aditya Putra">
    <meta name="keywords" content="Apotek, Digital, UberPay">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <title>UberPay</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="{{ url('assets/img/brand/apotek-favicon.png') }}" type="image/png">

    <!-- Icons -->
    {{-- <script src="https://unpkg.com/feather-icons"></script> --}}
    <link rel="stylesheet" href="{{ url('assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" type="text/css">

    <!-- Page plugins -->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/vendor/datatable-bs4/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" shref="{{ url('assets/vendor/sweetalert2/dist/sweetalert2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/vendor/select2/dist/css/select2.min.css') }}">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ url('assets/css/tabler.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-flags.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-payments.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-vendors.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/demo.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/custom.css') }}" type="text/css">
</head>

<body class="bg-white" data-spy="scroll" data-target="#navbar-landing" data-offset="0">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top" id="navbar-landing">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ url('assets/img/brand/apotek.png') }}" alt="apotek" height="50px">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link px-3 active" aria-current="page" href="{{ url('/#home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#service') }}">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#price') }}">Harga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#mobile') }}">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#help') }}">Bantuan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ url('/#help') }}">Panduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 btn btn-outline-primary rounded-pill" href="{{ url('login') }}">
                            <i data-feather="log-in" width="16" height="16" class="me-2"></i> Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="py-4" id="footer-main">
        <div class="container">
            <div class="text-center">
                <p><small>&copy; 2025. UberPay<br> Kelola Apotek Jadi Mudah,Pelayanan Apotek Maksimal, Bisnis Apotek Makin Tumbuh.</small></p>
            </div>
        </div>
    </footer>
    {{-- “Empowering Developers to Control Access Smarter.”
    “Your Access. Simplified.”
    “Smart Control for Every System.” --}}

    <!-- Core -->
    <script src="{{ url('assets/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/vendor/datatable-bs4/datatables.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ url('assets/vendor/moment.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datetimepicker.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datetimepicker.js') }}"></script>

    <!-- Custom -->
    <script src="{{ url('assets/js/tabler.min.js') }}"></script>
    <script type="text/javascript">
    // $(document).ready(function(){
    //     feather.replace();
    // });
    </script>
</body>

</html>