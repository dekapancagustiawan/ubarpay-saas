@extends('layouts.app')
@section('title', 'Supplier')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Supplier
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Supplier</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Supplier</h4>
            <a href="{{ route('supplier.create') }}" class="btn btn-primary">+ Tambah Supplier</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            {{-- <th>Kode</th> --}}
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            {{-- <th>Status</th> --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                        <tr>
                            {{-- <td>{{ $supplier->kode }}</td> --}}
                            <td>{{ $supplier->nama }}</td>
                            <td>{{ $supplier->alamat }}</td>
                            <td>{{ $supplier->telepon }}</td>
                            <td>{{ $supplier->email }}</td>
                            {{-- <td>
                                @if($supplier->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td> --}}
                            <td>
                            <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-sm btn-warning p-2"><i data-feather="edit-3" width="16" height="16" class=""></i></a>
                            <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger p-2 btn-delete" data-confirm="Hapus supplier ini?"><i data-feather="trash" width="16" height="16"></i></button>
                            </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada supplier</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    
            <div class="mt-3">
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
