@extends('layouts.app')
@section('title', 'Detail Transaksi')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Layanan</div>
        <h2 class="page-title">Detail Transaksi</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item">
                    <a href="#"><i data-feather="home"></i></a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('transaksi.index') }}">Transaksi</a>
                </li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">

    <!-- ================= HEADER INFO ================= -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>ID Transaksi</h5>
                    <p class="fw-bold">{{ $items->first()->id_transaksi }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Tanggal</h5>
                    <p>{{ \Carbon\Carbon::parse($items->first()->created_at)->format('d-m-Y H:i') }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Status</h5>
                    <span class="badge bg-success">
                        {{ $items->first()->status }}
                    </span>
                </div>
                <div class="col-md-6">
                    <h5>Metode Pembayaran</h5>
                    <p>{{ $items->first()->nama_metode_pembayaran }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= DETAIL ITEM ================= -->
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Detail Item Transaksi</h4>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total Harga</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp

                        @foreach($items as $index => $item)
                            @php $grandTotal += $item->total_harga; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->obat_id }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Grand Total</th>
                            <th colspan="2">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
