@extends('layouts.app')
@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            UberPay
        </div>
        <h2 class="page-title">
            Dashboard
        </h2>
    </div>
    <!-- Page title actions -->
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
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-4">📊 Dashboard Ringkasan</h3>
        </div>

        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Total Item</h5>
                            <h3>{{ $totalObat }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Total Stok</h5>
                            <h3>{{ $totalStok }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Customer</h5>
                            <h3>{{ $totalCustomer }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Transaksi Hari Ini</h5>
                            <h3>{{ $totalTransaksiHariIni }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mt-5">📈 Grafik Penjualan 7 Hari Terakhir</h5>
            <canvas id="chartPenjualan" height="100"></canvas>
        
            <div class="row mt-5">
                <div class="col-md-6">
                    <h5 class="text-danger">⚠️ Stok Menipis</h5>
                    <ul class="list-group">
                        @forelse ($stokMenipis as $stok)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $stok->obat->nama }} ({{ $stok->jumlah }} stok)</span>
                                <small class="text-muted">Batch: {{ $stok->batch }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Tidak ada stok menipis</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-warning">⏰ Obat Akan Kadaluarsa (≤ 30 hari)</h5>
                    <ul class="list-group">
                        @forelse ($kadaluarsa as $stok)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $stok->obat->nama }}</span>
                                <small>{{ \Carbon\Carbon::parse($stok->tanggal_kadaluarsa)->format('d M Y') }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Tidak ada yang akan kadaluarsa</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>



</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartPenjualan');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($penjualanHarian->pluck('tanggal')) !!},
            datasets: [{
                label: 'Total Penjualan',
                data: {!! json_encode($penjualanHarian->pluck('total')) !!},
                borderWidth: 3,
                tension: 0.3
            }]
        }
    });
</script>
@endsection
