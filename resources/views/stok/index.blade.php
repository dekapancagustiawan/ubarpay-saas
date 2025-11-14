@extends('layouts.app')
@section('title', 'Stok')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Stok
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Stok</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>📦 Kartu Stok Obat</h4>
            <div>
                <a href="{{ route('stok.masuk') }}" class="btn btn-success btn-sm">+ Stok Masuk</a>
                {{-- <a href="{{ route('stok.keluar') }}" class="btn btn-danger btn-sm">- Stok Keluar</a> --}}
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <div class="card-body">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th>Kadaluarsa</th>
                            <th>Jumlah</th>
                            <th>Harga Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stoks as $stok)
                        <tr class="{{ $stok->jumlah <= 5 ? 'table-warning' : '' }}">
                            <td>{{ $stok->obat->nama }}</td>
                            <td>{{ $stok->batch }}</td>
                            <td>{{ $stok->tanggal_kadaluarsa?->format('d M Y') }}</td>
                            <td>{{ $stok->jumlah }}</td>
                            <td>Rp {{ number_format($stok->harga_beli, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    @if(session('print_url'))
        <script>
            // buka tab baru otomatis
            window.open('{{ session('print_url') }}', '_blank');
        </script>
    @endif
@endsection
