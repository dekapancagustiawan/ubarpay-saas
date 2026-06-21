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
                        @forelse($plans as $plan)
                            <div class="col-12 mb-3">
                                <div class="border rounded p-4 position-relative overflow-hidden {{ ($activeInvoice && $activeInvoice->plan_id == $plan->id) ? 'border-primary' : '' }}" style="{{ ($activeInvoice && $activeInvoice->plan_id == $plan->id) ? 'border-width:2px; border-color:#4F46E5 !important;' : '' }}">
                                    @if($activeInvoice && $activeInvoice->plan_id == $plan->id)
                                        <div class="position-absolute top-0 end-0 bg-indigo text-indigo-fg px-3 py-1 small rounded-bottom">PAKET DIPILIH</div>
                                    @endif
                                    <h3 class="text-indigo mb-1">{{ $plan->name }}</h3>
                                    <p class="text-muted small">Masa aktif paket selama {{ $plan->duration_days }} hari.</p>
                                    
                                    <div class="my-3">
                                        <span class="h1 mb-0 fw-bold">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                                        <span class="text-muted">/ {{ $plan->duration_days }} hari</span>
                                    </div>
                                    
                                    <form action="{{ route('billing.select-plan') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        
                                        @if($activeInvoice && $activeInvoice->plan_id == $plan->id)
                                            <button type="button" class="btn btn-outline-indigo w-100 disabled" disabled>
                                                Pilihan Anda Saat Ini
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-indigo w-100 btn-select-plan" data-plan="{{ $plan->name }}">
                                                Pilih Paket & Tampilkan QRIS
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 text-muted">
                                Tidak ada paket berlangganan yang tersedia saat ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: QRIS Payment Gateway --}}
        <div class="col-md-5">
            @if($activeInvoice)
                @if($activeInvoice->status === 'draft')
                    <div class="card border-0 shadow-sm" id="qrisSection">
                        <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Instruksi Pembayaran</h4>
                            <span class="badge bg-secondary-lt">DRAFT</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="bg-indigo-lt p-3 rounded mb-3 text-start">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted py-1">No. Invoice:</td>
                                        <td class="fw-bold py-1 text-end">{{ $activeInvoice->invoice_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Paket:</td>
                                        <td class="fw-bold py-1 text-end">{{ $activeInvoice->plan_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Nominal:</td>
                                        <td class="fw-bold py-1 text-end text-success fs-3">Rp {{ number_format($activeInvoice->amount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>

                            <p class="text-muted small">Silakan scan kode QRIS di bawah ini menggunakan aplikasi e-wallet (GoPay, OVO, Dana, LinkAja, ShopeePay) atau Mobile Banking Anda.</p>
                            
                            {{-- QRIS Code Image --}}
                            <div class="p-3 bg-white border rounded d-inline-block mb-3">
                                @php
                                    $qrisUrl = \Illuminate\Support\Str::contains($qrisImagePath, 'settings') 
                                        ? asset('storage/' . $qrisImagePath) 
                                        : asset($qrisImagePath);
                                @endphp
                                <img src="{{ $qrisUrl }}" alt="QRIS Ubarpay" style="max-width:260px; height:auto;" class="img-fluid">
                            </div>

                            <div class="bg-light p-3 rounded mb-4 text-start">
                                <h5 class="mb-2 text-indigo">Petunjuk Transfer:</h5>
                                <div class="small text-muted" style="white-space: pre-line;">{!! e($paymentInstructions) !!}</div>
                            </div>

                            {{-- Payment Form --}}
                            <form action="{{ route('billing.pay') }}" method="POST" enctype="multipart/form-data" class="text-start mb-2">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label required fw-bold">Unggah Bukti Pembayaran (Image)</label>
                                    <input type="file" name="payment_receipt" class="form-control @error('payment_receipt') is-invalid @enderror" accept="image/*,application/pdf" required>
                                    @error('payment_receipt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint text-muted">Format yang didukung: JPG, JPEG, PNG, PDF. Max: 2MB.</small>
                                </div>

                                <button type="submit" class="btn btn-success w-100 btn-submit-payment">
                                    <i data-feather="check" class="me-2" style="width:16px;height:16px;"></i>
                                    Saya Sudah Bayar (Kirim Konfirmasi)
                                </button>
                            </form>

                            <form action="{{ route('billing.cancel-invoice', $activeInvoice->id) }}" method="POST" class="text-start">
                                @csrf
                                <button type="submit" class="btn btn-ghost-danger btn-cancel-invoice w-100 mt-2">
                                    Batalkan Invoice
                                </button>
                            </form>
                        </div>
                    </div>
                @elseif($activeInvoice->status === 'pending')
                    <div class="card border-0 shadow-sm">
                        <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Status Pembayaran</h4>
                            <span class="badge bg-warning text-warning-fg">PENDING APPROVAL</span>
                        </div>
                        <div class="card-body text-center py-4">
                            <i data-feather="clock" style="width:48px;height:48px;" class="text-warning mb-3"></i>
                            <h4>Menunggu Persetujuan Admin</h4>
                            <p class="text-muted small px-3">Pembayaran Anda sedang kami verifikasi. Silakan tunggu beberapa saat atau hubungi administrator jika membutuhkan bantuan cepat.</p>

                            <div class="bg-light p-3 rounded text-start mb-4">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted">No. Invoice:</td>
                                        <td class="fw-bold text-end">{{ $activeInvoice->invoice_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Paket:</td>
                                        <td class="fw-bold text-end">{{ $activeInvoice->plan_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Nominal:</td>
                                        <td class="fw-bold text-end text-success">Rp {{ number_format($activeInvoice->amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tanggal Kirim:</td>
                                        <td class="fw-bold text-end">{{ $activeInvoice->paid_requested_at ? $activeInvoice->paid_requested_at->format('d M Y H:i') : $activeInvoice->updated_at->format('d M Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>

                            @if($activeInvoice->payment_receipt)
                                <div class="mb-4">
                                    <a href="{{ asset('storage/' . $activeInvoice->payment_receipt) }}" target="_blank" class="btn btn-sm btn-ghost-indigo">
                                        <i data-feather="eye" class="me-1" style="width:14px;height:14px;"></i> Lihat Bukti Transfer
                                    </a>
                                </div>
                            @endif

                            <form action="{{ route('billing.cancel-invoice', $activeInvoice->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-cancel-invoice">
                                    Batalkan Pembayaran ini & Pilih Ulang Paket
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                <div class="card border-0 shadow-sm" id="qrisPlaceholder">
                    <div class="card-body text-center py-5 text-muted">
                        <i data-feather="credit-card" style="width:48px;height:48px;opacity:.4;" class="mb-3"></i>
                        <p class="mb-0">Pilih salah satu paket di sebelah kiri untuk melanjutkan ke halaman pembayaran.</p>
                    </div>
                </div>
            @endif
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
                                    <th>No. Invoice</th>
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
                                        <td class="fw-bold">{{ $p->invoice_number ?? '—' }}</td>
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
                                            @if($p->status === 'draft')
                                                <span class="badge bg-secondary text-secondary-fg">Draft</span>
                                            @elseif($p->status === 'pending')
                                                <span class="badge bg-warning text-warning-fg">Pending</span>
                                            @elseif($p->status === 'approved')
                                                <span class="badge bg-success text-success-fg">Approved</span>
                                            @elseif($p->status === 'rejected')
                                                <span class="badge bg-danger text-danger-fg" title="{{ $p->notes }}">Rejected</span>
                                            @elseif($p->status === 'cancelled')
                                                <span class="badge bg-dark text-dark-fg">Cancelled</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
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
        $('.btn-select-plan').click(function(e) {
            var planName = $(this).data('plan');
            if ($('#qrisSection').length > 0) {
                e.preventDefault();
                Swal.fire({
                    title: 'Ganti Paket Berlangganan?',
                    text: "Anda sedang memiliki invoice yang belum dibayar. Membuat invoice baru untuk paket " + planName + " akan otomatis membatalkan invoice lama.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Ganti!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value) {
                        $(this).closest('form').submit();
                    }
                });
            }
        });

        $('.btn-cancel-invoice').click(function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Batalkan Invoice?',
                text: "Apakah Anda yakin ingin membatalkan transaksi pembayaran ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Kembali'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
