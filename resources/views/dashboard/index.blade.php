@extends('layouts.app')
@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            UbarPay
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
                    <div class="card shadow-sm bg-success text-white card-clickable" data-toggle="modal" data-target="#itemModal">
                        <div class="card-body text-center">
                            <h5>Total Item</h5>
                            <h3>{{ $totalObat }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-success text-white card-clickable" data-toggle="modal" data-target="#stokModal">
                        <div class="card-body text-center">
                            <h5>Total Stok</h5>
                            <h3>{{ $totalStok }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-success text-white card-clickable" data-toggle="modal" data-target="#customerModal">
                        <div class="card-body text-center">
                            <h5>Customer</h5>
                            <h3>{{ $totalCustomer }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-success text-white card-clickable" data-toggle="modal" data-target="#transaksiModal">
                        <div class="card-body text-center">
                            <h5>Transaksi Hari Ini</h5>
                            <h3>{{ $totalTransaksiHariIni }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <div class="row mb-3">
                <div class="col-md-6">
                    <h5 class="mt-5">📈 Grafik Penjualan</h5>
                    <canvas id="chartPenjualan" height="100"></canvas>
                </div>
                <div class="col-md-6">
                    <h5 class="mt-5">📈 Grafik Pembelian</h5>
                    <canvas id="chartPembelian" class="mt-4" height="80"></canvas>
                </div>

            </div>

            <div class="row">
                <!-- Grafik Harian -->
                <div class="col-md-12 mb-4">
                    <h5>Pendapatan Harian (7 Hari)</h5>
                    <canvas id="chartHarian" height="100"></canvas>
                </div>

                <!-- Grafik Bulanan -->
                <div class="col-md-12 mb-4">
                    <h5>Pendapatan Bulanan (12 Bulan)</h5>
                    <canvas id="chartBulanan" height="100"></canvas>
                </div>

                <!-- Grafik Per Obat -->
                <div class="col-md-12 mb-4">
                    <h5>Pendapatan Per Obat (Top 10)</h5>
                    <canvas id="chartObat" height="100"></canvas>
                </div>
            </div>
        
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

    <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="itemModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="itemModalLabel">Data Item</h5>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered nowrap" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list['obats'] as $obat)
                                    <tr>
                                        <td>{{ $obat->kode.' - '.$obat->nama }}<br><p class="text-muted">{{ $obat->kategori->nama }}<br>{{ $obat->jenis }}</p></td>
                                        <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                        <td>{{ $obat->deskripsi }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="stokModal" tabindex="-1" role="dialog" aria-labelledby="stokModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="stokModalLabel">Data Stok</h5>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered nowrap" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Batch</th>
                                    <th>Tanggal Kadaluarsa</th>
                                    <th>Jumlah</th>
                                    <th>Supllier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list['stoks'] as $stok)
                                    <tr>
                                        <td>{{ $stok->nama_obat }}</td>
                                        <td>{{ $stok->baych }}</td>
                                        <td>{{ $stok->tanggal_kadaluarsa }}</td>
                                        <td>{{ $stok->jumlah }}</td>
                                        <td>{{ $stok->nama_supplier }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerModalLabel">Data Customer</h5>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered nowrap" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list['customers'] as $customer)
                                    <tr>
                                        <td>{{ $customer->nama }}</td>
                                        <td>{{ $customer->alamat }}</td>
                                        <td>{{ $customer->no_telp }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="transaksiModal" tabindex="-1" role="dialog" aria-labelledby="transaksiModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transaksiModalLabel">Data Transaksi</h5>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered nowrap" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Total Harga</th>
                                    <th>Metode Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list['transaksi_hari_ini'] as $transaksi)
                                    <tr>
                                        <td>{{ $transaksi->nama }}</td>
                                        <td>{{ $transaksi->jumlah }}</td>
                                        <td>{{ $transaksi->harga_satuan }}</td>
                                        <td>{{ $transaksi->total_harga }}</td>
                                        <td>{{ $transaksi->nama_metode }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-clickable {
        cursor: pointer;
        transition: 0.2s ease;
    }

    .card-clickable:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.25);
        opacity: 0.95;
    }
</style>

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

    // PEMBELIAN
    new Chart(document.getElementById('chartPembelian'), {
        type: 'line',
        data: {
            labels: {!! json_encode($pembelianHarian->pluck('tanggal')) !!},
            datasets: [{
                label: 'Total Pembelian',
                data: {!! json_encode($pembelianHarian->pluck('total')) !!},
                borderWidth: 3,
                tension: 0.3
            }]
        }
    });

    // PENDAPATAN
    new Chart(document.getElementById('chartHarian'), {
        type: 'line',
        data: {
            labels: {!! json_encode($labelsHarian) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($dataHarian) !!},
                borderWidth: 2,
                tension: 0.3,
                borderColor: '#4F46E5',
                pointBackgroundColor: '#4F46E5',
                fill: false,
            }]
        }
    });

    new Chart(document.getElementById('chartBulanan'), {
        type: 'line',
        data: {
            labels: {!! json_encode($labelsBulanan) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($dataBulanan) !!},
                borderWidth: 2,
                tension: 0.3,
                borderColor: '#10B981',
                pointBackgroundColor: '#10B981',
                fill: false,
            }]
        }
    });

    new Chart(document.getElementById('chartObat'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($labelsObat) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($dataObat) !!},
                borderWidth: 2,
                tension: 0.3,
                borderColor: '#F59E0B',
                pointBackgroundColor: '#F59E0B',
                fill: false,
            }]
        }
    });
</script>
@endsection
