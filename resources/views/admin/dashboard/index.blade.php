@extends('layouts.app')

@section('title', 'Platform Admin Dashboard')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Super Admin</div>
        <h2 class="page-title">Monitoring Platform UbarPay</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container-xl">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex">
                <div>
                    <i data-feather="check-circle" class="me-2"></i>
                </div>
                <div>
                    {{ session('success') }}
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div>
                    <i data-feather="alert-triangle" class="me-2"></i>
                </div>
                <div>
                    {{ session('error') }}
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- WIDGETS SECTION --}}
    <div class="row row-cards mb-4">
        {{-- Total Apoteks --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard') }}#apotek-table" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">
                                <i data-feather="home"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                {{ $totalApoteks }} Apotek
                            </div>
                            <div class="text-muted small">
                                Total Terdaftar
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Active Subscriptions --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard', ['status' => 'active']) }}#apotek-table" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <i data-feather="shield"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                {{ $activeSubscriptions }} Active
                            </div>
                            <div class="text-muted small">
                                Langganan Aktif
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Trial Users --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard', ['status' => 'trial']) }}#apotek-table" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-yellow text-white avatar">
                                <i data-feather="gift"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                {{ $trialUsers }} Tenants
                            </div>
                            <div class="text-muted small">
                                Pengguna Trial Aktif
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Expired Subscriptions --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard', ['status' => 'expired']) }}#apotek-table" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-red text-white avatar">
                                <i data-feather="alert-octagon"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                {{ $expiredSubscriptions }} Expired
                            </div>
                            <div class="text-muted small">
                                Total Kedaluwarsa
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Pending Payments --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.payments.index') }}" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-orange text-white avatar">
                                <i data-feather="clock"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                {{ $pendingPayments }} Invoices
                            </div>
                            <div class="text-muted small">
                                Pembayaran Pending
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Revenue This Month --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.payments.index') }}" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-teal text-white avatar">
                                <i data-feather="trending-up"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}
                            </div>
                            <div class="text-muted small">
                                Pendapatan Bulan Ini
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- New Registrations Today --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard', ['registration_date' => date('Y-m-d')]) }}#apotek-table" class="card card-sm border-0 shadow-sm text-reset text-decoration-none card-hover-effect">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-azure text-white avatar">
                                <i data-feather="user-plus"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                +{{ $newRegistrationsToday }} Apotek
                            </div>
                            <div class="text-muted small">
                                Registrasi Hari Ini
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- New Registrations This Month --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-purple text-white avatar">
                                <i data-feather="calendar"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">
                                +{{ $newRegistrationsThisMonth }} Apotek
                            </div>
                            <div class="text-muted small">
                                Registrasi Bulan Ini
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTERS CARD --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-0 pb-0">
            <h4 class="card-title">Filter Pencarian</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3">
                {{-- Search text --}}
                <div class="col-md-3">
                    <label class="form-label small text-muted">Cari Apotek, Owner, Email</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                </div>
                
                {{-- Status License --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status Lisensi</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="trial" {{ request('status') === 'trial' ? 'selected' : '' }}>Trial</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
 
                {{-- Plan --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted">Paket Langganan</label>
                    <select name="plan" class="form-select">
                        <option value="">Semua Paket</option>
                        @foreach($plansList as $pName)
                            <option value="{{ $pName }}" {{ request('plan') === $pName ? 'selected' : '' }}>{{ $pName }}</option>
                        @endforeach
                    </select>
                </div>
 
                {{-- Registration Date --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted">Tanggal Registrasi</label>
                    <input type="date" name="registration_date" class="form-control" value="{{ request('registration_date') }}">
                </div>
 
                {{-- Trial End Date --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted">Tanggal Berakhir Trial</label>
                    <input type="date" name="trial_end_date" class="form-control" value="{{ request('trial_end_date') }}">
                </div>
 
                {{-- Buttons --}}
                <div class="col-md-1 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>
 
    {{-- APOTEK MONITORING TABLE --}}
    <div class="card border-0 shadow-sm" id="apotek-table">
        <div class="card-header border-0 pb-0">
            <h4 class="card-title">Daftar Pemantauan Apotek</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Nama Apotek</th>
                            <th>Owner</th>
                            <th>Paket Aktif</th>
                            <th>Status Lisensi</th>
                            <th>Tgl Registrasi</th>
                            <th>Tgl Akhir Trial</th>
                            <th>Tgl Akhir Sub</th>
                            <th>Last Login Owner</th>
                            <th class="w-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($apoteks as $ap)
                            <tr>
                                <td class="fw-bold">{{ $ap->name }}</td>
                                <td>
                                    <div class="fw-bold">{{ $ap->owner_name }}</div>
                                    <small class="text-muted">{{ $ap->owner_email }}</small>
                                </td>
                                <td class="fw-bold">{{ $ap->current_plan }}</td>
                                <td>
                                    @if($ap->license_status === 'trial')
                                        <span class="badge bg-yellow text-yellow-fg">Trial</span>
                                    @elseif($ap->license_status === 'active')
                                        <span class="badge bg-success text-success-fg">Active</span>
                                    @elseif($ap->license_status === 'expired')
                                        <span class="badge bg-red text-red-fg">Expired</span>
                                    @elseif($ap->license_status === 'suspended')
                                        <span class="badge bg-dark text-dark-fg">Suspended</span>
                                    @else
                                        <span class="badge bg-secondary text-secondary-fg">{{ $ap->license_status }}</span>
                                    @endif
                                </td>
                                <td>{{ $ap->created_at->format('d M Y') }}</td>
                                <td>{{ $ap->trial_ends_at_label }}</td>
                                <td>{{ $ap->subscription_ends_at_label }}</td>
                                <td>{{ $ap->owner_last_login }}</td>
                                <td>
                                    @if($ap->license_status === 'suspended')
                                        <form action="{{ route('admin.apoteks.toggle-status', $ap->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success btn-toggle-status" data-action="unsuspend">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.apoteks.toggle-status', $ap->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger btn-toggle-status" data-action="suspend">
                                                Suspend
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <p class="mb-0">Tidak ada data apotek yang cocok dengan filter pencarian.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center justify-content-between border-0 pb-3 pt-3">
                <p class="m-0 text-muted">Showing <span>{{ $apoteks->firstItem() ?? 0 }}</span> to <span>{{ $apoteks->lastItem() ?? 0 }}</span> of <span>{{ $apoteks->total() }}</span> entries</p>
                <div class="pagination m-0 ms-auto">
                    {{ $apoteks->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.btn-toggle-status').click(function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var action = $(this).data('action');
            var title = action === 'suspend' ? 'Suspend Lisensi Apotek?' : 'Aktifkan Kembali Lisensi Apotek?';
            var text = action === 'suspend' 
                ? 'Ini akan memblokir semua akses modul operasional bagi semua karyawan di apotek ini.'
                : 'Ini akan memulihkan akses operasional apotek ini seperti sedia kala.';
            var confirmBtnText = action === 'suspend' ? 'Ya, Suspend!' : 'Ya, Aktifkan!';
            var confirmBtnColor = action === 'suspend' ? '#d33' : '#2fb344';

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: confirmBtnColor,
                cancelButtonColor: '#3085d6',
                confirmButtonText: confirmBtnText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
