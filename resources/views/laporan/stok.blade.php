@extends('layouts.app')
@section('title', 'Laporan Stok')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Laporan Stok
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Stok</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>📋 Laporan Stok & Kadaluarsa</h3>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('laporan.stok.pdf') }}" target="_blank" class="btn btn-danger">Export PDF</a>
                <a href="{{ route('laporan.stok.excel') }}" class="btn btn-success">Export Excel</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr class="table-primary">
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Batch</th>
                            <th>Jumlah</th>
                            <th>Kadaluarsa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stok as $s)
                            <tr @class(['table-danger' => \Carbon\Carbon::parse($s->tanggal_kadaluarsa)->isPast()])>
                                <td>{{ $s->obat->kode ?? '-' }}</td>
                                <td>{{ $s->obat->nama ?? '-' }}</td>
                                <td>{{ $s->batch }}</td>
                                <td>{{ $s->jumlah }}</td>
                                <td>{{ \Carbon\Carbon::parse($s->tanggal_kadaluarsa)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada data stok</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
