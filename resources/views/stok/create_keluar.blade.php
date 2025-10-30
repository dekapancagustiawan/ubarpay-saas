@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Stok Keluar</h4>
    <form method="POST" action="{{ route('stok.store') }}">
        @csrf
        <input type="hidden" name="tipe" value="keluar">

        <div class="mb-3">
            <label>Obat</label>
            <select name="obat_id" class="form-control" required>
                <option value="">-- Pilih Obat --</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id }}">{{ $obat->nama }} (stok: {{ $obat->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
