@extends('layouts.app')
@section('title', 'Transaksi')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Layanan</div>
        <h2 class="page-title">Transaksi</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item">
                    <a href="#"><i data-feather="home"></i></a>
                </li>
                <li class="breadcrumb-item active">Transaksi</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Transaksi</h4>
            <a href="{{ route('stok.keluar') }}" class="btn btn-primary">+ Transaksi</a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="datatable">
                    <thead class="table-light">
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($datas as $data)
                        <tr>
                            <td>{{ $data->id_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y H:i') }}</td>
                            <td>Rp {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-success">{{ $data->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('transaksi.detail', $data->id_transaksi) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        @if(session('print_url'))
            Swal.fire({
                title: 'Transaksi Berhasil!',
                text: 'Apakah Anda ingin mencetak struk?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Cetak!',
                cancelButtonText: 'Tutup'
            }).then((result) => {
                if (result.value) {
                    window.open("{{ session('print_url') }}", "_blank");
                }
            });
        @endif
    });
</script>
@endpush
