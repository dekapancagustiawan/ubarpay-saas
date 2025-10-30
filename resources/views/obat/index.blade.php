@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Obat</h4>
    <a href="{{ route('obat.create') }}" class="btn btn-primary">+ Tambah Obat</a>
</div>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat..." class="form-control w-25 d-inline-block">
    <button class="btn btn-secondary">Cari</button>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Stok</th>
            <th>Supplier</th>
            <th>Kadaluarsa</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($obats as $obat)
        <tr class="{{ $obat->stok < $obat->min_stok ? 'table-warning' : '' }}">
            <td>{{ $obat->kode }}</td>
            <td>{{ $obat->nama }}</td>
            <td>{{ $obat->jenis }}</td>
            <td>{{ $obat->stok }}</td>
            <td>{{ $obat->supplier->nama ?? '-' }}</td>
            <td>{{ $obat->kadaluarsa }}</td>
            <td>
                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-sm btn-info">Edit</a>
                <form action="{{ route('obat.destroy', $obat) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus obat ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $obats->links() }}
@endsection
