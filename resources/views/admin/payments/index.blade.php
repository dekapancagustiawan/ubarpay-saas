@extends('layouts.app')

@section('title', 'Persetujuan Pembayaran Lisensi')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Super Admin</div>
        <h2 class="page-title">Persetujuan Pembayaran</h2>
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

    <div class="card border-0 shadow-sm">
        <div class="card-header border-0 pb-0">
            <h4 class="card-title">Daftar Menunggu Persetujuan</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Apotek</th>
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
                                <td>
                                    <div class="fw-bold">{{ $p->apotek->name ?? 'Apotek Tidak Diketahui' }}</div>
                                    <small class="text-muted">Slug: {{ $p->apotek->slug ?? '—' }}</small>
                                </td>
                                <td>{{ $p->created_at->format('d M Y H:i') }}</td>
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
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i data-feather="check-circle" style="width:40px;height:40px;opacity:.3;" class="mb-2"></i>
                                    <p class="mb-0">Tidak ada pembayaran yang membutuhkan persetujuan saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
                text: "Ini akan mengaktifkan atau memperpanjang lisensi apotek terkait selama 30 hari.",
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
                text: "Konfirmasi pembayaran ini akan ditolak dan apotek terkait akan mendapatkan pemberitahuan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Tolak!',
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
