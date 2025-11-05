@extends('layouts.app')
@section('title', 'Obat')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Monitoring Stok & Kadaluarsa
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Monitoring Stok & Kadaluarsa</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>⚠️ Stok Menipis</h4>
        </div>

        <div class="table-responsive">
            <div class="card-body">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th>Jumlah</th>
                            <th>Minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokMenipis as $s)
                            <tr>
                                <td>{{ $s->obat->nama }}</td>
                                <td>{{ $s->batch }}</td>
                                <td><span class="text-danger fw-bold">{{ $s->jumlah }}</span></td>
                                <td>{{ $s->minimum_stok }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada stok menipis ✅</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>⏳ Akan Kadaluarsa (≤30 Hari)</h4>
        </div>

        <div class="table-responsive">
            <div class="card-body">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th>Tanggal Kadaluarsa</th>
                            <th>Sisa Hari</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokAkanKadaluarsa as $s)
                            <tr>
                                <td>{{ $s->obat->nama }}</td>
                                <td>{{ $s->batch }}</td>
                                <td>{{ $s->tanggal_kadaluarsa->format('d M Y') }}</td>
                                <td>{{ now()->diffInDays($s->tanggal_kadaluarsa, false) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada obat yang akan kadaluarsa ✅</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>❌ Sudah Kadaluarsa</h4>
        </div>

        <div class="table-responsive">
            <div class="card-body">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th>Tanggal Kadaluarsa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokKadaluarsa as $s)
                            <tr>
                                <td>{{ $s->obat->nama }}</td>
                                <td>{{ $s->batch }}</td>
                                <td class="text-danger fw-bold">{{ $s->tanggal_kadaluarsa->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Tidak ada obat kadaluarsa ✅</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
