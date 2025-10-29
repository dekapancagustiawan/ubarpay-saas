@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Menu</h3>
        <a href="{{ route('menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Route</th>
                <th>Parent</th>
                <th>Order</th>
                <th>Icon</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($menu as $menuItem)
                <tr>
                    <td>{{ $menuItem->title }}</td>
                    <td>{{ $menuItem->route }}</td>
                    <td>{{ $menuItem->parent?->title ?? '-' }}</td>
                    <td>{{ $menuItem->order }}</td>
                    <td><i class="{{ $menuItem->icon }}"></i> {{ $menuItem->icon }}</td>
                    <td>
                        <a href="{{ route('menus.edit', $menuItem->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('menus.destroy', $menuItem->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
