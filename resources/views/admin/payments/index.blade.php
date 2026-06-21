@extends('layouts.app')

@section('title', 'Persetujuan Pembayaran Lisensi')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Super Admin</div>
        <h2 class="page-title">Persetujuan Pembayaran Lisensi</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Persetujuan Pembayaran</li>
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

    {{-- STATS WIDGETS ROW --}}
    <div class="row row-cards mb-4">
        {{-- Pending Approval --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-warning text-white avatar">
                                <i data-feather="clock"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-warning">
                                {{ $pendingCount }} Invoices
                            </div>
                            <div class="text-muted small">
                                Pending Approval
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Approved Today --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <i data-feather="check-circle"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-success">
                                {{ $approvedToday }} Invoices
                            </div>
                            <div class="text-muted small">
                                Approved Today
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rejected Today --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-danger text-white avatar">
                                <i data-feather="x-circle"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-danger">
                                {{ $rejectedToday }} Invoices
                            </div>
                            <div class="text-muted small">
                                Rejected Today
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monthly Revenue --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-teal text-white avatar">
                                <i data-feather="trending-up"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-teal">
                                Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}
                            </div>
                            <div class="text-muted small">
                                Monthly Revenue
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header border-0 pb-0">
            <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                <li class="nav-item">
                    <a href="#pending-payments" class="nav-link active" data-bs-toggle="tab">Menunggu Persetujuan</a>
                </li>
                <li class="nav-item">
                    <a href="#history-payments" class="nav-link" data-bs-toggle="tab">Riwayat Pembayaran</a>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                {{-- TAB 1: PENDING PAYMENTS --}}
                <div class="tab-pane active show" id="pending-payments">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>No. Invoice</th>
                                    <th>Apotek</th>
                                    <th>Owner</th>
                                    <th>Tanggal Kirim</th>
                                    <th>Paket</th>
                                    <th>Nominal</th>
                                    <th>Bukti Transfer</th>
                                    <th class="w-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingPayments as $p)
                                    <tr>
                                        <td class="fw-bold">{{ $p->invoice_number ?? '—' }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $p->apotek->name ?? 'Apotek Tidak Diketahui' }}</div>
                                            <small class="text-muted">Slug: {{ $p->apotek->slug ?? '—' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $owner = $p->apotek ? $p->apotek->owner_user : null;
                                            @endphp
                                            <div class="fw-bold">{{ $owner ? $owner->name : '—' }}</div>
                                            <small class="text-muted">{{ $owner ? $owner->email : '—' }}</small>
                                        </td>
                                        <td>{{ $p->paid_requested_at ? $p->paid_requested_at->format('d M Y H:i') : $p->created_at->format('d M Y H:i') }}</td>
                                        <td class="fw-bold">{{ $p->plan_name }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($p->payment_receipt)
                                                <a href="{{ asset('storage/' . $p->payment_receipt) }}" target="_blank" class="btn btn-sm btn-ghost-indigo">
                                                    <i data-feather="eye" class="me-1" style="width:12px;height:12px;"></i> Lihat Bukti
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                {{-- Approve --}}
                                                <form action="{{ route('admin.payments.approve', $p->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success btn-approve">
                                                        Setujui
                                                    </button>
                                                </form>

                                                {{-- Reject --}}
                                                <form action="{{ route('admin.payments.reject', $p->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger btn-reject">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            <i data-feather="check-circle" style="width:40px;height:40px;opacity:.3;" class="mb-2"></i>
                                            <p class="mb-0">Tidak ada pembayaran yang membutuhkan persetujuan saat ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 2: HISTORICAL PAYMENTS --}}
                <div class="tab-pane" id="history-payments">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>No. Invoice</th>
                                    <th>Apotek</th>
                                    <th>Owner</th>
                                    <th>Tanggal</th>
                                    <th>Paket</th>
                                    <th>Nominal</th>
                                    <th>Bukti</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($historicalPayments as $p)
                                    <tr>
                                        <td class="fw-bold">{{ $p->invoice_number ?? '—' }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $p->apotek->name ?? 'Apotek Tidak Diketahui' }}</div>
                                            <small class="text-muted">Slug: {{ $p->apotek->slug ?? '—' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $histOwner = $p->apotek ? $p->apotek->owner_user : null;
                                            @endphp
                                            <div class="fw-bold">{{ $histOwner ? $histOwner->name : '—' }}</div>
                                            <small class="text-muted">{{ $histOwner ? $histOwner->email : '—' }}</small>
                                        </td>
                                        <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                                        <td class="fw-bold">{{ $p->plan_name }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($p->payment_receipt)
                                                <a href="{{ asset('storage/' . $p->payment_receipt) }}" target="_blank" class="btn btn-sm btn-ghost-indigo">
                                                    <i data-feather="eye" class="me-1" style="width:12px;height:12px;"></i> Bukti
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($p->status === 'draft')
                                                <span class="badge bg-secondary text-secondary-fg">Draft</span>
                                            @elseif($p->status === 'approved')
                                                <span class="badge bg-success text-success-fg">Approved</span>
                                            @elseif($p->status === 'rejected')
                                                <span class="badge bg-danger text-danger-fg">Rejected</span>
                                            @elseif($p->status === 'cancelled')
                                                <span class="badge bg-dark text-dark-fg">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($p->status === 'approved')
                                                <small class="text-muted">
                                                    Disetujui oleh: <strong>{{ $p->approvedBy->name ?? 'Admin' }}</strong><br>
                                                    Pada: {{ $p->approved_at ? $p->approved_at->format('d M Y H:i') : '—' }}
                                                </small>
                                            @elseif($p->status === 'rejected')
                                                <small class="text-danger">
                                                    Alasan: <strong>{{ $p->notes ?? 'Tidak ada catatan' }}</strong>
                                                </small>
                                            @elseif($p->status === 'cancelled')
                                                <small class="text-muted">Dibatalkan oleh Pengguna</small>
                                            @else
                                                <small class="text-muted">—</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-5">
                                            <p class="mb-0">Tidak ada riwayat pembayaran.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.btn-approve').click(function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Setujui Pembayaran?',
                text: "Ini akan mengaktifkan lisensi apotek terkait berdasarkan paket yang dipilih.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2fb344',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });

        $('.btn-reject').click(function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Tolak Pembayaran?',
                text: "Konfirmasi pembayaran ini akan ditolak. Masukkan alasan penolakan (opsional):",
                input: 'text',
                inputPlaceholder: 'Contoh: Bukti transfer buram/tidak terbaca',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value !== undefined) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'notes',
                        value: result.value
                    }).appendTo(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
