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
                            <th>Customer</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            {{-- <th>Harga Satuan</th> --}}
                            {{-- <th>Total</th> --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $key => $items)
                            @php
                                $first = $items->first();
                                $totalTransaksi = $items->sum('total_harga');
                                [$userId, $time] = explode('|', $key);
                            @endphp

                            <tr>
                                <td>{{ \Carbon\Carbon::parse($time)->format('d/m/Y H:i') }}</td>
                                <td>{{ $first->customer->nama ?? '-' }}</td>
                                <td>{{ $items->sum('jumlah') }}</td>
                                <td>Rp {{ number_format($totalTransaksi, 0, ',', '.') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#detail-{{ $loop->index }}">
                                        Detail
                                    </button>
                                    <a href="{{ route('transaksi-obat.cetak', [
                                            'ids' => implode(',', $items->pluck('id')->toArray())
                                        ]) }}" 
                                        target="_blank"
                                        class="btn btn-sm btn-primary">
                                            Cetak
                                    </a>
                                </td>
                            </tr>

                            <tr class="collapse bg-light" id="detail-{{ $loop->index }}">
                                <td colspan="5">
                                    <table class="table table-sm table-bordered mt-2">
                                        <thead>
                                            <tr>
                                                <th>Produk</th>
                                                <th>Jumlah</th>
                                                <th>Harga Satuan</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $it)
                                                <tr>
                                                    <td>{{ $it->obat->nama.' - '.$it->id }}</td>
                                                    <td>{{ $it->jumlah }}</td>
                                                    <td>Rp {{ number_format($it->harga_satuan,0,',','.') }}</td>
                                                    <td>Rp {{ number_format($it->total_harga,0,',','.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                    {{-- <tfoot>
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total</td>
                            <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot> --}}
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
