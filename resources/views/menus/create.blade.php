@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Menu Baru</h3>
    <form action="{{ route('menus.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Route (opsional)</label>
            <input type="text" name="route" class="form-control">
        </div>
        <div class="mb-3">
            <label>Icon (opsional)</label>
            <input type="text" name="icon" class="form-control" placeholder="misal: bi bi-house">
        </div>
        <div class="mb-3">
            <label>Parent Menu</label>
            <select name="parent_id" class="form-select">
                <option value="">-- Tidak Ada (Menu Utama) --</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}">{{ $parent->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="is_active" class="form-select">
                <option value="true">Aktif</option>
                <option value="false">Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Urutan</label>
            <input type="number" name="order" class="form-control" value="0">
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
