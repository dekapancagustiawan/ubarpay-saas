@extends('layouts.app')
@section('title', 'Laporan Pembelian')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Laporan Pembelian
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Pembelian</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>📦 Laporan Pembelian per Supplier</h3>
        </div>

        <div class="card-body">
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <label>Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-4 align-self-end">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>

            <div class="mb-3">
                <a href="{{ route('laporan.pembelian.pdf', ['dari'=>$dari, 'sampai'=>$sampai]) }}" target="_blank" class="btn btn-danger">Export PDF</a>
                <a href="{{ route('laporan.pembelian.excel', ['dari'=>$dari, 'sampai'=>$sampai]) }}" class="btn btn-success">Export Excel</a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr class="table-primary">
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th>Jumlah</th>
                            <th>Harga Beli</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $t)
                            <tr>
                                <td>{{ $t->created_at->format('d/m/Y') }}</td>
                                <td>{{ $t->obat->nama ?? '-' }}</td>
                                <td>{{ $t->stok->supplier->nama ?? '-' }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td>Rp {{ number_format($t->harga_satuan,0,',','.') }}</td>
                                <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada data pembelian</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total</td>
                            <td>Rp {{ number_format($total,0,',','.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
