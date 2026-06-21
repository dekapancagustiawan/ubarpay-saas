@extends('layouts.app')

@section('title', 'Billing & Subscription')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">UbarPay</div>
        <h2 class="page-title">Billing & Subscription</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Billing</li>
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

    <div class="row g-4">
        {{-- LEFT COLUMN: Current License Info + Pricing Plan --}}
        <div class="col-md-7">
            {{-- 1. Current License Status Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Status Lisensi Aktif</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if($status === 'trial')
                            <div class="badge bg-yellow text-yellow-fg px-3 py-2 fs-4">TRIAL</div>
                            <div>
                                <h4 class="m-0">Masa Percobaan 30 Hari</h4>
                                <small class="text-muted">Gratis untuk apotek baru</small>
                            </div>
                        @elseif($status === 'active')
                            <div class="badge bg-green text-green-fg px-3 py-2 fs-4">AKTIF</div>
                            <div>
                                <h4 class="m-0">Berlangganan Aktif</h4>
                                <small class="text-muted">Plan: {{ $license->plan_name ?? 'Standard' }}</small>
                            </div>
                        @elseif($status === 'expired')
                            <div class="badge bg-red text-red-fg px-3 py-2 fs-4">EXPIRED</div>
                            <div>
                                <h4 class="m-0">Masa Aktif Berakhir</h4>
                                <small class="text-danger">Akses modul operasional dibatasi</small>
                            </div>
                        @elseif($status === 'suspended')
                            <div class="badge bg-dark text-dark-fg px-3 py-2 fs-4">SUSPENDED</div>
                            <div>
                                <h4 class="m-0">Lisensi Ditangguhkan</h4>
                                <small class="text-danger">Silakan hubungi administrator</small>
                            </div>
                        @endif
                    </div>

                    <div class="row bg-light rounded p-3 g-2">
                        <div class="col-6">
                            <span class="text-muted d-block small">Mulai Berlaku</span>
                            <strong>
                                @if($license->status === 'trial')
                                    {{ $license->trial_started_at ? $license->trial_started_at->format('d M Y') : '—' }}
                                @else
                                    {{ $license->subscription_started_at ? $license->subscription_started_at->format('d M Y') : '—' }}
                                @endif
                            </strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block small">Tanggal Berakhir</span>
                            <strong class="{{ $status === 'expired' ? 'text-danger' : '' }}">
                                @if($endsAt)
                                    {{ $endsAt->format('d M Y') }}
                                @else
                                    —
                                @endif
                            </strong>
                        </div>
                        <div class="col-12 mt-2 pt-2 border-top">
                            @if($status === 'trial' || $status === 'active')
                                <div class="text-muted small">
                                    Tersisa <span class="badge bg-indigo text-indigo-fg fw-bold">{{ $daysRemaining }} hari</span> sebelum kedaluwarsa.
                                </div>
                            @else
                                <div class="text-danger small fw-bold">
                                    Lisensi Anda sudah kedaluwarsa. Silakan lakukan pembayaran untuk memulihkan akses operasional apotek Anda.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Pricing Plans --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Paket Berlangganan UbarPay</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="border rounded p-4 position-relative overflow-hidden" style="border-color:#4F46E5 !important;">
                                <div class="position-absolute top-0 end-0 bg-indigo text-indigo-fg px-3 py-1 small rounded-bottom">BEST SELLER</div>
                                <h3 class="text-indigo mb-1">Standard Plan</h3>
                                <p class="text-muted small">Solusi lengkap untuk manajemen Apotek modern Anda.</p>
                                
                                <div class="my-3">
                                    <span class="h1 mb-0 fw-bold">Rp 50.000</span>
                                    <span class="text-muted">/ bulan</span>
                                </div>
                                
                                <ul class="list-unstyled space-y-2 mb-4">
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Full Access POS (Penjualan Obat)</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Inventory & Product Management</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Purchasing & Stock Management</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Order Transactions & Monitoring</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Laporan Penjualan, Pembelian, Laba/Rugi</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2 mb-2">
                                        <i data-feather="check" class="text-success" style="width:18px;height:18px;"></i>
                                        <span>Employee Management & RBAC</span>
                                    </li>
                                </ul>

                                <button type="button" class="btn btn-indigo w-100" id="btnSelectPlan">
                                    Pilih Paket & Bayar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: QRIS Payment Gateway --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm d-none" id="qrisSection">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Pembayaran via QRIS</h4>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted small">Silakan scan kode QRIS di bawah ini dengan aplikasi dompet digital Anda (GoPay, OVO, Dana, LinkAja, atau Mobile Banking).</p>
                    
                    {{-- QRIS Code Image --}}
                    <div class="p-3 bg-white border rounded d-inline-block mb-3">
                        <img src="{{ asset('assets/img/qris.png') }}" alt="QRIS Ubarpay" style="max-width:260px; height:auto;" class="img-fluid">
                    </div>

                    <div class="bg-indigo-lt p-3 rounded mb-4 text-start">
                        <h5 class="mb-2 text-indigo">Petunjuk Transfer:</h5>
                        <ol class="small mb-0 ps-3">
                            <li class="mb-1">Scan QRIS merchant <strong>UBARPAY</strong> di atas.</li>
                            <li class="mb-1">Masukkan nominal pembayaran tepat sebesar <strong>Rp 150.000</strong>.</li>
                            <li class="mb-1">Selesaikan transaksi di aplikasi e-wallet / banking Anda.</li>
                            <li>Unggah bukti pembayaran pada form di bawah untuk konfirmasi.</li>
                        </ol>
                    </div>

                    {{-- Payment Form --}}
                    <form action="{{ route('billing.pay') }}" method="POST" enctype="multipart/form-data" class="text-start">
                        @csrf
                        <input type="hidden" name="plan_name" value="Standard Plan">
                        <input type="hidden" name="amount" value="150000">

                        <div class="mb-3">
                            <label class="form-label required">Bukti Pembayaran (Image)</label>
                            <input type="file" name="payment_receipt" class="form-control @error('payment_receipt') is-invalid @enderror" accept="image/*" required>
                            @error('payment_receipt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-hint text-muted">Format yang didukung: JPG, JPEG, PNG. Max: 2MB.</small>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i data-feather="check" class="me-2" style="width:16px;height:16px;"></i>
                            Saya Sudah Bayar (Kirim Konfirmasi)
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm" id="qrisPlaceholder">
                <div class="card-body text-center py-5 text-muted">
                    <i data-feather="credit-card" style="width:48px;height:48px;opacity:.4;" class="mb-3"></i>
                    <p class="mb-0">Pilih salah satu paket di sebelah kiri untuk menampilkan kode QRIS pembayaran.</p>
                </div>
            </div>
        </div>

        {{-- BOTTOM FULL ROW: Payment History Table --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Riwayat Pembayaran</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Paket</th>
                                    <th>Nominal</th>
                                    <th>Metode</th>
                                    <th>Bukti Transaksi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $p)
                                    <tr>
                                        <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                                        <td class="fw-bold">{{ $p->plan_name }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                        <td><span class="badge bg-azure-lt">{{ $p->payment_method }}</span></td>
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
                                            @if($p->status === 'pending')
                                                <span class="badge bg-warning text-warning-fg">Pending</span>
                                            @elseif($p->status === 'approved')
                                                <span class="badge bg-success text-success-fg">Approved</span>
                                            @elseif($p->status === 'rejected')
                                                <span class="badge bg-danger text-danger-fg">Rejected</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada transaksi pembayaran.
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
        $('#btnSelectPlan').click(function() {
            $('#qrisPlaceholder').addClass('d-none');
            $('#qrisSection').removeClass('d-none');
            $('html, body').animate({
                scrollTop: $("#qrisSection").offset().top - 20
            }, 500);
        });
    });
</script>
@endsection
