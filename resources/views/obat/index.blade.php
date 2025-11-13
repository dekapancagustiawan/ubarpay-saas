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
            Obat
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Obat</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Obat</h4>
            <a href="{{ route('obat.create') }}" class="btn btn-primary">+ Tambah Obat</a>
        </div>

        <div class="table-responsive">
            <div class="card-body">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Harga</th>
                            <th>Supplier</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($obats as $obat)
                        <tr class="{{ $obat->stok < $obat->min_stok ? 'table-warning' : '' }}">
                            <td>{{ $obat->kode }}</td>
                            <td>{{ $obat->nama }}</td>
                            <td>{{ $obat->jenis }}</td>
                            <td>{{ $obat->harga }}</td>
                            <td>{{ $obat->supplier->nama ?? '-' }}</td>
                            <td>
                                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-warning p-2">
                                    <i data-feather="edit-3" width="16" height="16" class=""></i>
                                </a>
                                <form action="{{ route('obat.destroy', $obat) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger p-2" onclick="return confirm('Hapus obat ini?')">
                                    <i data-feather="trash" width="16" height="16"></i>
                                </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
