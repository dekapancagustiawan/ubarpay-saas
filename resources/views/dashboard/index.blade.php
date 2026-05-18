@extends('layouts.app')

@section('title', 'Dashboard')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">UbarPay</div>
        <h2 class="page-title">Dashboard</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')

{{-- ══════════════════════════════════════════════════════════════════
     SELAMAT DATANG
══════════════════════════════════════════════════════════════════ --}}
<div class="db-welcome mb-4">
    <div class="db-welcome-inner">
        <div>
            <div class="db-welcome-label">Selamat Datang,</div>
            <div class="db-welcome-name">{{ Auth::user()->name }} 👋</div>
            <div class="db-welcome-sub">
                <i data-feather="calendar" style="width:13px;height:13px;margin-top:-2px;"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} &nbsp;·&nbsp;
                <i data-feather="clock" style="width:13px;height:13px;margin-top:-2px;"></i>
                <span id="liveClock">--:--</span>
            </div>
        </div>
        <div class="db-welcome-badge">
            <span>{{ Auth::user()->role->name }}</span>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════
     SHORTCUT MENU
══════════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    @php
    $shortcuts = [
        ['label'=>'POS',        'icon'=>'shopping-cart', 'color'=>'#4F46E5', 'bg'=>'#EEF2FF', 'route'=>'stok.keluar'],
        ['label'=>'Pemesanan',  'icon'=>'file-text',     'color'=>'#0891B2', 'bg'=>'#ECFEFF', 'route'=>'transaksi.index'],
        ['label'=>'Pelanggan',  'icon'=>'users',         'color'=>'#059669', 'bg'=>'#ECFDF5', 'route'=>'customers.index'],
        ['label'=>'Produk',     'icon'=>'package',       'color'=>'#D97706', 'bg'=>'#FFFBEB', 'route'=>'obat.index'],
        ['label'=>'Stok',       'icon'=>'archive',       'color'=>'#7C3AED', 'bg'=>'#F5F3FF', 'route'=>'stok.index'],
        ['label'=>'Analitik',   'icon'=>'bar-chart-2',   'color'=>'#DB2777', 'bg'=>'#FDF2F8', 'route'=>'laporan.penjualan'],
    ];
    @endphp
    @foreach($shortcuts as $sc)
    <div class="col-6 col-sm-4 col-lg-2">
        <a href="{{ route($sc['route']) }}" class="db-shortcut" style="--sc-color:{{ $sc['color'] }};--sc-bg:{{ $sc['bg'] }}">
            <div class="db-shortcut-icon">
                <i data-feather="{{ $sc['icon'] }}"></i>
            </div>
            <div class="db-shortcut-label">{{ $sc['label'] }}</div>
        </a>
    </div>
    @endforeach
</div>

{{-- ══════════════════════════════════════════════════════════════════
     4 CARD TREND
══════════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Pendapatan Hari Ini --}}
    <div class="col-sm-6 col-xl-3">
        <div class="db-kpi-card" style="--kpi-color:#4F46E5;--kpi-bg:linear-gradient(135deg,#4F46E5,#7C3AED)">
            <div class="db-kpi-icon"><i data-feather="dollar-sign"></i></div>
            <div class="db-kpi-label">Pendapatan Hari Ini</div>
            <div class="db-kpi-value">Rp {{ number_format($pendapatanHariIni,0,',','.') }}</div>
            <div class="db-kpi-sub">{{ $totalTransaksiHariIni }} transaksi hari ini</div>
        </div>
    </div>

    {{-- Obat Kadaluarsa --}}
    <div class="col-sm-6 col-xl-3">
        <div class="db-kpi-card" style="--kpi-color:#DC2626;--kpi-bg:linear-gradient(135deg,#DC2626,#EF4444)">
            <div class="db-kpi-icon"><i data-feather="alert-triangle"></i></div>
            <div class="db-kpi-label">Obat Kadaluarsa</div>
            <div class="db-kpi-value">{{ $jumlahKadaluarsa }} <span style="font-size:1rem">item</span></div>
            <div class="db-kpi-sub">Kedaluwarsa ≤ 30 hari ke depan</div>
        </div>
    </div>

    {{-- Obat Terlaris --}}
    <div class="col-sm-6 col-xl-3">
        <div class="db-kpi-card" style="--kpi-color:#059669;--kpi-bg:linear-gradient(135deg,#059669,#10B981)">
            <div class="db-kpi-icon"><i data-feather="trending-up"></i></div>
            <div class="db-kpi-label">Obat Terlaris Hari Ini</div>
            <div class="db-kpi-value" style="font-size:1.25rem;line-height:1.3">
                {{ $obatTerlaris ? \Illuminate\Support\Str::limit($obatTerlaris->obat, 18) : '—' }}
            </div>
            <div class="db-kpi-sub">
                {{ $obatTerlaris ? $obatTerlaris->qty.' unit terjual' : 'Belum ada transaksi' }}
            </div>
        </div>
    </div>

    {{-- Rata-rata Pesanan --}}
    <div class="col-sm-6 col-xl-3">
        <div class="db-kpi-card" style="--kpi-color:#D97706;--kpi-bg:linear-gradient(135deg,#D97706,#F59E0B)">
            <div class="db-kpi-icon"><i data-feather="clipboard"></i></div>
            <div class="db-kpi-label">Rata-rata Pesanan</div>
            <div class="db-kpi-value">{{ number_format($rataRataPesanan, 1) }} <span style="font-size:1rem">/hari</span></div>
            <div class="db-kpi-sub">Rata-rata 7 hari terakhir</div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════════
     ROW: GRAFIK AKTIVITAS + RINGKASAN TOP 5 OBAT
══════════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Grafik Aktivitas Penjualan Hari Ini --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 pb-2 d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="card-title mb-1">
                        <i data-feather="activity" class="me-2 text-primary" style="width:18px;height:18px"></i>
                        Aktivitas Penjualan Hari Ini
                    </h5>
                    <div class="text-muted" style="font-size:.78rem;padding-left:2px">{{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</div>
                </div>
                <span class="badge bg-primary-lt ms-2">Per Jam</span>
            </div>
            <div class="card-body">
                <canvas id="chartAktivitasHariIni" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Top 5 Obat Terlaris --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-0 pb-2">
                <h5 class="card-title mb-1">
                    <i data-feather="award" class="me-2 text-warning" style="width:18px;height:18px"></i>
                    Top 5 Obat Terlaris
                </h5>
                <div class="text-muted" style="font-size:.78rem;padding-left:2px">{{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="card-body p-0">
                @if($top5ObatTerlaris->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i data-feather="inbox" style="width:40px;height:40px;opacity:.3"></i>
                        <p class="mt-2 mb-0">Belum ada transaksi hari ini</p>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($top5ObatTerlaris as $i => $item)
                        <li class="list-group-item px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="db-rank db-rank-{{ $i+1 }}">{{ $i+1 }}</div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="max-width:160px">{{ $item->obat }}</div>
                                    <div style="font-size:.75rem;color:#6b7280;margin-top:1px">{{ number_format($item->qty) }} unit terjual</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-success" style="font-size:.85rem">
                                        Rp {{ number_format($item->total,0,',','.') }}
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════════
     ROW: RINCIAN PEMBAYARAN + STOK ALERT
══════════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Rincian Pembayaran by Metode --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="height:350px">
            <div class="card-header border-0 pb-0">
                <h5 class="card-title mb-0">
                    <i data-feather="credit-card" class="me-2 text-success" style="width:18px;height:18px"></i>
                    Rincian Pembayaran
                </h5>
                <div class="card-subtitle text-muted mt-1">Per metode pembayaran hari ini</div>
            </div>
            <div class="card-body d-flex flex-column" style="overflow-y:auto">
                @if($rincianPembayaran->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i data-feather="credit-card" style="width:36px;height:36px;opacity:.3"></i>
                        <p class="mt-2 mb-0">Belum ada transaksi hari ini</p>
                    </div>
                @else
                    @php
                        $totalBayar = $rincianPembayaran->sum('total');
                        $payColors = ['#4F46E5','#059669','#D97706','#DB2777','#0891B2','#7C3AED'];
                    @endphp
                    <div style="max-height:160px;flex-shrink:0">
                        <canvas id="chartPembayaran"></canvas>
                    </div>
                    <ul class="list-unstyled mt-3 mb-0">
                        @foreach($rincianPembayaran as $i => $p)
                        <li class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <span class="db-dot" style="background:{{ $payColors[$i % count($payColors)] }}"></span>
                                <span class="fw-semibold">{{ $p->metode }}</span>
                                <span class="badge bg-secondary-lt text-secondary ms-1">{{ $p->jumlah_transaksi }}x</span>
                            </div>
                            <span class="text-success fw-bold">Rp {{ number_format($p->total,0,',','.') }}</span>
                        </li>
                        @endforeach
                        <li class="d-flex justify-content-between pt-2">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary">Rp {{ number_format($totalBayar,0,',','.') }}</span>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </div>

    {{-- Stok Alert: Menipis & Kadaluarsa --}}
    <div class="col-lg-7">
        <div class="row g-3 h-100">
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header border-0 pb-0">
                        <h5 class="card-title mb-0">
                            <i data-feather="alert-circle" class="me-2 text-danger" style="width:18px;height:18px"></i>
                            Stok Menipis
                        </h5>
                    </div>
                    <div class="card-body p-0" style="max-height:280px;overflow-y:auto">
                        <ul class="list-group list-group-flush">
                            @forelse($stokMenipis as $stok)
                            <li class="list-group-item px-3 py-2">
                                <div class="fw-semibold" style="font-size:.875rem">{{ $stok->obat->nama }}</div>
                                <div class="d-flex justify-content-between mt-1">
                                    <small class="text-muted">Batch: {{ $stok->batch }}</small>
                                    <span class="badge bg-danger-lt text-danger">{{ $stok->jumlah }} stok</span>
                                </div>
                            </li>
                            @empty
                            <li class="list-group-item text-muted text-center py-4">
                                <i data-feather="check-circle" class="text-success" style="width:20px;height:20px"></i>
                                <br><small>Stok aman</small>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header border-0 pb-0">
                        <h5 class="card-title mb-0">
                            <i data-feather="clock" class="me-2 text-warning" style="width:18px;height:18px"></i>
                            Mendekati Kadaluarsa
                        </h5>
                    </div>
                    <div class="card-body p-0" style="max-height:280px;overflow-y:auto">
                        <ul class="list-group list-group-flush">
                            @forelse($kadaluarsa as $stok)
                            <li class="list-group-item px-3 py-2">
                                <div class="fw-semibold" style="font-size:.875rem">{{ $stok->obat->nama }}</div>
                                <div class="d-flex justify-content-between mt-1">
                                    <small class="text-muted">Exp:</small>
                                    <span class="badge bg-warning-lt text-warning">
                                        {{ \Carbon\Carbon::parse($stok->tanggal_kadaluarsa)->format('d M Y') }}
                                    </span>
                                </div>
                            </li>
                            @empty
                            <li class="list-group-item text-muted text-center py-4">
                                <i data-feather="check-circle" class="text-success" style="width:20px;height:20px"></i>
                                <br><small>Tidak ada yang kadaluarsa</small>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════════
     STYLES
══════════════════════════════════════════════════════════════════ --}}
<style>
/* Welcome Banner */
.db-welcome {
    background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #4f46e5 100%);
    border-radius: 16px;
    padding: 1.5rem 2rem;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.db-welcome::before {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 180px; height: 180px;
    background: rgba(255,255,255,.05);
    border-radius: 50%;
}
.db-welcome::after {
    content: '';
    position: absolute;
    right: 60px; bottom: -60px;
    width: 120px; height: 120px;
    background: rgba(255,255,255,.05);
    border-radius: 50%;
}
.db-welcome-inner { display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 1; }
.db-welcome-label { font-size: .875rem; opacity: .8; margin-bottom: 2px; }
.db-welcome-name  { font-size: 1.6rem; font-weight: 700; line-height: 1.2; }
.db-welcome-sub   { font-size: .8rem; opacity: .7; margin-top: 6px; display: flex; align-items: center; gap: 6px; }
.db-welcome-badge span {
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.25);
    color: #fff;
    padding: 4px 14px;
    border-radius: 50px;
    font-size: .8rem;
    font-weight: 600;
    backdrop-filter: blur(4px);
}

/* Shortcut */
.db-shortcut {
    display: flex; flex-direction: column; align-items: center;
    padding: 1.1rem .5rem;
    background: #fff;
    border-radius: 14px;
    border: 1.5px solid #f1f1f1;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
    text-decoration: none !important;
    transition: transform .18s, box-shadow .18s, border-color .18s;
    gap: 8px;
}
.db-shortcut:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,.1);
    border-color: var(--sc-color);
}
.db-shortcut-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    background: var(--sc-bg);
    display: flex; align-items: center; justify-content: center;
    color: var(--sc-color);
}
.db-shortcut-icon i { width: 22px; height: 22px; }
.db-shortcut-label { font-size: .8rem; font-weight: 600; color: #374151; }

/* KPI Cards */
.db-kpi-card {
    background: var(--kpi-bg);
    border-radius: 16px;
    padding: 1.4rem 1.5rem;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,.12);
    transition: transform .18s, box-shadow .18s;
}
.db-kpi-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,0,0,.18); }
.db-kpi-card::after {
    content: ''; position: absolute;
    right: -20px; bottom: -20px;
    width: 100px; height: 100px;
    background: rgba(255,255,255,.1);
    border-radius: 50%;
}
.db-kpi-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    background: rgba(255,255,255,.2);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 12px;
}
.db-kpi-icon i { width: 20px; height: 20px; }
.db-kpi-label { font-size: .78rem; opacity: .85; margin-bottom: 4px; font-weight: 500; }
.db-kpi-value { font-size: 1.55rem; font-weight: 800; line-height: 1.2; }
.db-kpi-sub   { font-size: .75rem; opacity: .75; margin-top: 6px; }

/* Rank badges */
.db-rank {
    width: 26px; height: 26px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .75rem; flex-shrink: 0;
    background: #e5e7eb; color: #6b7280;
}
.db-rank-1 { background: #FEF3C7; color: #92400E; }
.db-rank-2 { background: #F3F4F6; color: #4B5563; }
.db-rank-3 { background: #FEE2E2; color: #991B1B; }

/* Dot untuk legend pembayaran */
.db-dot {
    display: inline-block;
    width: 10px; height: 10px;
    border-radius: 50%; flex-shrink: 0;
}
</style>

{{-- ══════════════════════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Live Clock
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    document.getElementById('liveClock').textContent = h+':'+m+':'+s;
}
updateClock();
setInterval(updateClock, 1000);

// ── Grafik Aktivitas Per Jam ────────────────────────────────────
const labelsJam = {!! json_encode($labelsJam) !!};
const dataJam   = {!! json_encode($dataJam) !!};

new Chart(document.getElementById('chartAktivitasHariIni'), {
    type: 'line',
    data: {
        labels: labelsJam,
        datasets: [{
            label: 'Penjualan (Rp)',
            data: dataJam,
            borderColor: '#4F46E5',
            backgroundColor: 'rgba(79,70,229,.12)',
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#4F46E5',
            pointRadius: 4,
            pointHoverRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : (v >= 1000 ? (v/1000).toFixed(0)+'rb' : v))
                },
                grid: { color: 'rgba(0,0,0,.05)' }
            },
            x: { grid: { display: false } }
        }
    }
});

// ── Grafik Pembayaran (Doughnut) ────────────────────────────────
@if($rincianPembayaran->isNotEmpty())
const payLabels = {!! json_encode($rincianPembayaran->pluck('metode')) !!};
const payData   = {!! json_encode($rincianPembayaran->pluck('total')) !!};
const payColors = ['#4F46E5','#059669','#D97706','#DB2777','#0891B2','#7C3AED'];

new Chart(document.getElementById('chartPembayaran'), {
    type: 'doughnut',
    data: {
        labels: payLabels,
        datasets: [{
            data: payData,
            backgroundColor: payColors.slice(0, payLabels.length),
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.label + ': Rp ' + Number(ctx.parsed).toLocaleString('id-ID')
                }
            }
        }
    }
});
@endif
</script>

@endsection
