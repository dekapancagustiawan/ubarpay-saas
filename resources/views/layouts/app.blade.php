<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="UbarPay">
    <meta name="author" content="UbarPay">
    <meta name="keywords" content="ubarpay, erp, apotek">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="preconnect" href="https://fonts.gstatic.com">

    <title>
        @if(View::hasSection('title'))
            @yield('title') -
        @endif
        UbarPay
    </title>

    <!-- Favicon -->
    <link rel="icon" href="{{ url('assets/img/brand/apotek-favicon.png') }}" type="image/png">

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="{{ url('assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" type="text/css">

    <!-- Page plugins -->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/vendor/datatable-bs4/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous"> -->
    <link rel="stylesheet" type="text/css" shref="{{ url('assets/vendor/sweetalert2/dist/sweetalert2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/vendor/select2/dist/css/select2.min.css') }}">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ url('assets/css/tabler.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-flags.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-payments.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/tabler-vendors.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/demo.min.css') }}"/>
    <link rel="stylesheet" href="{{ url('assets/css/custom.css') }}" type="text/css">

    <script src="//unpkg.com/alpinejs" defer></script>

    @stack('module-styles')
</head>

<body class="antialiased">
    <!-- PERMISSION BAR -->
    <div class="position-relative bg-warning w-100 py-3 text-center d-none" id="permissionBar">
        <div class="container text-white">
            Izinkan mengirim notifikasi melalui aplikasi ini
            <a href="javascript:void(0)" class="btn btn-sm btn-success rounded-pill btnNotification">Berikan Izin</a>
        </div>
    </div>
    <!-- END PERMISSION BAR -->
    @php
        $name = Auth::user()->name;
        $words = explode(' ', $name);
        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
        $stokMenipisCount = \App\Models\Stok::menipis()->count();
        $stokKadaluarsaCount = \App\Models\Stok::kadaluarsa()->count();
        
        $inAppNotifications = [];
        if (Auth::check() && app(\App\Services\ApotekContext::class)->hasApotek()) {
            $inAppNotifications = \App\Models\InAppNotification::where('is_read', false)->latest()->get();
        }
        $inAppNotifCount = count($inAppNotifications);
        $totalNotifCount = $stokMenipisCount + $stokKadaluarsaCount + $inAppNotifCount;

        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
    @endphp

    <div class="wrapper">
        <!-- SIDEBAR -->
        <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="#">
                        <img src="{{ url('assets/img/brand/apotek.png') }}" height="40" alt="UbarPay" class="navbar-brand-image">
                    </a>
                </h1>
                <div class="navbar-nav flex-row d-lg-none">
                    <div class="nav-item dropdown d-none d-md-flex me-3">
                        <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></svg>
                            @if($totalNotifCount > 0)
                                <span class="badge bg-red">{{ $totalNotifCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-card">
                            <div class="card">
                                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                    <div class="divide-y">
                                        @if($totalNotifCount > 0)
                                            @if ($stokMenipisCount > 0)
                                                <div class="div-link py-2" data-link="{{ route('monitoring.index') }}" style="cursor: pointer;">
                                                    <p class='m-0'>
                                                        <small class='text-muted'>{{ date('d/m/Y H:i') }}</small><br>
                                                        <strong>Stok obat menipis</strong>
                                                    </p>
                                                </div>
                                            @endif
                                            @if ($stokKadaluarsaCount > 0)
                                                <div class="div-link py-2" data-link="{{ route('monitoring.index') }}" style="cursor: pointer;">
                                                    <p class='m-0'>
                                                        <small class='text-muted'>{{ date('d/m/Y H:i') }}</small><br>
                                                        <strong>Stok obat kadaluarsa</strong>
                                                    </p>
                                                </div>
                                            @endif
                                            @foreach($inAppNotifications as $notif)
                                                <div class="py-2 border-bottom d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <p class='m-0 small'>
                                                            <small class='text-muted'>{{ $notif->created_at->format('d/m/Y H:i') }}</small><br>
                                                            <strong>{{ $notif->title }}</strong><br>
                                                            <span class="text-muted">{{ $notif->message }}</span>
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('notifications.read', $notif->id) }}" class="btn btn-sm btn-ghost-success py-0 px-1 ms-2" title="Tandai dibaca">
                                                        <i data-feather="check" style="width: 12px; height: 12px;"></i>
                                                    </a>
                                                </div>
                                            @endforeach
                                            <div class="text-center pt-2">
                                                <form action="{{ route('notifications.read-all') }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-ghost-indigo py-0 px-2 small">Tandai Semua Dibaca</button>
                                                </form>
                                            </div>
                                        @else 
                                            <div class="text-center text-muted py-3"><small>Tidak ada pemberitahuan</small></div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar bg-primary text-white rounded-circle">{{ $initials }}</span>
                            <div class="d-none d-xl-block ps-2">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="mt-1 small text-muted">{{ Auth::user()->role->name }}</div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            {{-- <a href="{{ url('activitylog') }}" class="dropdown-item">Aktivitas</a> --}}
                            <a href="{{ route('monitoring.index') }}" class="dropdown-item">Pemberitahuan</a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ url('setting') }}" class="dropdown-item">Pengaturan</a>
                            <a href="{{ url('logout') }}" class="dropdown-item">Keluar</a>
                        </div>
                    </div>
                </div>
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        @foreach ($menus as $menu)
                            @php
                                $childActive = $menu->children->contains(function($child){
                                    return request()->routeIs($child->route.'*');
                                });
                            @endphp
                            @if ($menu->is_active)
                                @php
                                    $allowedMenuIds = Auth::user()->role->menus->pluck('id')->toArray();
                                @endphp
                                @if ($menu->children->where('is_active', true)->whereIn('id', $allowedMenuIds)->count() > 0)
                                    <li class="nav-item my-1 {{ $childActive ? 'active' : '' }}">
                                        <a class="nav-link nav-link-main accordion-heading {{ $childActive ? '' : 'collapsed' }}" data-bs-target="#menu_{{ $menu->id }}" data-bs-toggle="collapse" aria-expanded="{{ $childActive ? true : false }}">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block me-2">
                                                <i data-feather="{{ $menu->icon }}"></i>
                                            </span>
                                            <span class="nav-link-title">{{ $menu->title }}</span>
                                            <span class="ms-auto">
                                                <i data-feather="chevron-down" width="10" height="10"></i>
                                            </span>
                                        </a>
                                        <ul class="collapse {{ $childActive ? 'show' : '' }}" id="menu_{{ $menu->id }}">
                                            @foreach ($menu->children->whereIn('id', $allowedMenuIds) as $child)
                                                @if ($child->is_active)
                                                    @php
                                                        $link = '#';
                                                        if ($child->route && Route::has($child->route)) {
                                                            try { $link = route($child->route); } catch (\Exception $e) {}
                                                        }
                                                    @endphp
                                                    <li class="nav-item">
                                                        <a href="{{ $link }}" class="nav-link {{ request()->routeIs($child->route) ? 'active' : '' }}">
                                                            <i class="bi bi-dot me-2"></i>
                                                            <span class="nav-link-title">{{ $child->title }}</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    @php
                                        $link = '#';
                                        if ($menu->route && Route::has($menu->route)) {
                                            try { $link = route($menu->route); } catch (\Exception $e) {}
                                        }
                                    @endphp
                                    <li class="nav-item my-1 ">
                                        <a class="nav-link nav-link-main {{ request()->routeIs($menu->route) ? 'active' : '' }}" href="{{ $link }}" aria-expanded="false">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block me-2">
                                                <i data-feather="{{ $menu->icon }}"></i>
                                            </span>
                                            <span class="nav-link-title">{{ $menu->title }}</span>
                                        </a>
                                    </li>

                                @endif
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>
        <!-- END SIDEBAR -->
        <!-- HEADER -->
        <header class="navbar navbar-expand-md navbar-light d-none d-lg-flex d-print-none">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-nav flex-row order-md-last">
                    <!-- Notification -->
                    {{-- @php $notif = NotifHelp::render(); @endphp --}}
                    <div class="nav-item dropdown d-none d-md-flex me-3">
                        <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></svg>
                            @if($totalNotifCount > 0)
                                <span class="badge bg-red">{{ $totalNotifCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-card dropdown-notif">
                            <div class="card">
                                <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                                    <div class="divide-y">
                                        @if($totalNotifCount > 0)
                                            @if ($stokMenipisCount > 0)
                                                <div class="div-link py-2" data-link="{{ route('monitoring.index') }}" style="cursor: pointer;">
                                                    <p class='m-0'>
                                                        <small class='text-muted'>{{ date('d/m/Y H:i') }}</small><br>
                                                        <strong>Stok obat menipis</strong>
                                                    </p>
                                                </div>
                                            @endif
                                            @if ($stokKadaluarsaCount > 0)
                                                <div class="div-link py-2" data-link="{{ route('monitoring.index') }}" style="cursor: pointer;">
                                                    <p class='m-0'>
                                                        <small class='text-muted'>{{ date('d/m/Y H:i') }}</small><br>
                                                        <strong>Stok obat kadaluarsa</strong>
                                                    </p>
                                                </div>
                                            @endif
                                            @foreach($inAppNotifications as $notif)
                                                <div class="py-2 border-bottom d-flex justify-content-between align-items-start text-start">
                                                    <div>
                                                        <p class='m-0 small'>
                                                            <small class='text-muted'>{{ $notif->created_at->format('d/m/Y H:i') }}</small><br>
                                                            <strong>{{ $notif->title }}</strong><br>
                                                            <span class="text-muted">{{ $notif->message }}</span>
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('notifications.read', $notif->id) }}" class="btn btn-sm btn-ghost-success py-0 px-1 ms-2" title="Tandai dibaca">
                                                        <i data-feather="check" style="width: 12px; height: 12px;"></i>
                                                    </a>
                                                </div>
                                            @endforeach
                                            <div class="text-center pt-2">
                                                <form action="{{ route('notifications.read-all') }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-ghost-indigo py-0 px-2 small">Tandai Semua Dibaca</button>
                                                </form>
                                            </div>
                                        @else 
                                            <div class="text-center text-muted py-3"><small>Tidak ada pemberitahuan</small></div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Notification -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar bg-primary text-white rounded-circle">{{ $initials }}</span>
                            <div class="d-none d-xl-block ps-2">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="mt-1 small text-muted">{{ Auth::user()->role->name }}</div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            {{-- <a href="{{ url('activitylog') }}" class="dropdown-item">Aktivitas</a> --}}
                            <a href="{{ route('monitoring.index') }}" class="dropdown-item">Pemberitahuan</a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ url('setting') }}" class="dropdown-item">Pengaturan</a>
                            <a href="{{ url('logout') }}" class="dropdown-item">Keluar</a>
                        </div>
                    </div>
                </div>
                <div></div>
            </div>

        </header>
        <!-- END HEADER -->
        <div class="page-wrapper">
            <div class="container-xl">
                <div class="page-header d-print-none">
                    <!-- Header Content -->
                    @yield('nav')
                </div>
            </div>
            <div class="page-body">
                <div class="container-xl d-flex flex-column justify-content-center">
                    <!-- Main Content -->
                    @yield('content')
                </div>
            </div>
            <footer class="footer footer-transparent d-print-none">
                <div class="container">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item"><a href="#" class="link-secondary">Buku Panduan</a></li>
                                <li class="list-inline-item"><a href="#" class="link-secondary">Video Panduan</a></li>
                                <li class="list-inline-item"><a href="#" class="link-secondary">Bantuan</a></li>
                              </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                     &copy; 2026. Ubarpay
                                </li>
                                <li class="list-inline-item">
                                    IFIA
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Core -->
    <script src="{{ url('assets/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/vendor/datatable-bs4/datatables.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ url('assets/vendor/moment.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datetimepicker.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-datetimepicker.js') }}"></script>
    <script src="{{ url('assets/vendor/shortcutjs/shortcut.js') }}"></script>
    <script src="{{ url('assets/libs/litepicker/dist/litepicker.js') }}"></script>

    <!-- Datatable -->
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>

    <!-- Optional JS -->
    <script src="{{ url('assets/vendor/chart.js/dist/Chart.min.js') }}"></script>
    <script src="{{ url('assets/vendor/chart.js/dist/Chart.extension.js') }}"></script>
    <!-- <script src="{{ url('assets/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="{{ url('assets/vendor/select2/dist/js/select2.min.js') }}"></script>

    <!-- Jquery Validation -->
    <script type="text/javascript" src="{{ url('assets/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script type="text/javascript" src="{{ url('assets/vendor/jquery-validation/additional-methods.js') }}"></script>
    <script type="text/javascript">
    $(document).ready(function(){
        jQuery.validator.addMethod("alphanumeric", function(value, element) {
            return this.optional(element) || /^[\w.\%\-\_\&\(\)\s\,\?\!]+$/i.test(value);
        }, "Letters, numbers, and underscores only please");
    });
    </script>
    <!-- /Jquery Validation / -->
    <!-- Custom -->
    <script src="{{ url('assets/js/tabler.min.js') }}"></script>
    <script type="text/javascript">
    $(document).ready(function(){

        // Feather Icon
        feather.replace();

        // Select2
        $('.select2').select2();

        $('#datatable').DataTable({
            responsive: true,
            destroy: true,
            pageLength: 10,
            language: {
                "url": "{{ url('assets/json/datatable-id.json') }}",
                // paginate: {
                //     next: '<i class="fas fa-angle-right"></i>',
                //     previous: '<i class="fas fa-angle-left"></i>'
                // }
            }
        });

        $('.datatable').ready(function(){
            feather.replace();
        });

        $('.div-link').click(function(){
            var link = $(this).attr('data-link');

            document.location = link;
        });

        // Notification
        $('.btnNotification').click(function(){
            Notification.requestPermission();
            console.log("Request permission");
        });


        var permission = Notification.permission;

        console.log(permission);

        if(permission === 'default'){

            console.log('show bar notif');

            $('#permissionBar').removeClass('d-none');
            $('#permissionBar').addClass('d-block');
        }

        // Global Delete Confirmation
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var message = $(this).data('confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });
    });
    </script>
    @yield('script')

    @stack('module-scripts')
    @stack('scripts')
</body>

</html>