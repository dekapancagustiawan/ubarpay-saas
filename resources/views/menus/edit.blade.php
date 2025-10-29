@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Menu: {{ $menu->title }}</h3>
    <form action="{{ route('menus.update', $menu->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="title" class="form-control" value="{{ $menu->title }}" required>
        </div>
        <div class="mb-3">
            <label>Route</label>
            <input type="text" name="route" class="form-control" value="{{ $menu->route }}">
        </div>
        <div class="mb-3">
            <label>Icon</label>
            <input type="text" name="icon" class="form-control" value="{{ $menu->icon }}">
        </div>
        <div class="mb-3">
            <label>Parent Menu</label>
            <select name="parent_id" class="form-select">
                <option value="">-- Tidak Ada (Menu Utama) --</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" {{ $menu->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->title }}
                    </option>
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
            <input type="number" name="order" class="form-control" value="{{ $menu->order }}">
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
