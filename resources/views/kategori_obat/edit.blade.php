@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Kategori Obat</h4>
    <form action="{{ route('kategori-obat.update', $kategoriObat->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="{{ $kategoriObat->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $kategoriObat->deskripsi }}</textarea>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
