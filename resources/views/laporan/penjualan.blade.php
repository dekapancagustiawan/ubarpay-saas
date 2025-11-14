@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Laporan Penjualan
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Penjualan</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-4">🧾 Laporan Penjualan</h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('laporan.penjualan') }}" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-4 align-self-end">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
            
            <div class="mb-3">
                <a href="{{ route('laporan.penjualan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
                <a href="{{ route('laporan.penjualan.excel', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr class="table-primary">
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Customer</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $t)
                            <tr>
                                <td>{{ $t->created_at->format('d/m/Y') }}</td>
                                <td>{{ $t->obat->nama ?? '-' }}</td>
                                <td>{{ $t->customer->nama ?? '-' }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td>Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total</td>
                            <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
