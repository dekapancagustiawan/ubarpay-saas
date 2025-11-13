@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">💰 Laporan Laba - Rugi</h3>

    <form class="row mb-4" method="GET" action="{{ route('laporan.laba_rugi') }}">
        <div class="col-md-4">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="{{ $dari }}">
        </div>
        <div class="col-md-4">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100">Tampilkan</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th>Total Penjualan</th>
                    <td class="text-end">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Total Pembelian</th>
                    <td class="text-end">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Laba Bersih</th>
                    <td class="text-end fw-bold {{ $labaBersih < 0 ? 'text-danger' : 'text-success' }}">
                        Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <a href="{{ route('laporan.laba_rugi.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}"
            target="_blank" class="btn btn-danger mt-3">
            Export PDF
        </a>
        </div>
    </div>
</div>
@endsection
