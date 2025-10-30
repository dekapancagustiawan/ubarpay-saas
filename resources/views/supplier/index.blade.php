@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Daftar Supplier</h4>
        <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm">+ Tambah Supplier</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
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
                    <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada supplier</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection
