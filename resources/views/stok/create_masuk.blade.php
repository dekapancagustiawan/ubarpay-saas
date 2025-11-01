@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Stok Masuk</h4>
    <form method="POST" action="{{ route('stok.storeMasuk') }}">
        @csrf

        <div class="mb-3">
            <label>Obat</label>
            <select name="obat_id" class="form-control" required>
                <option value="">-- Pilih Obat --</option>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}">{{ $obat->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nomor Batch</label>
            <input type="text" name="batch" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga Beli (opsional)</label>
            <input type="number" step="0.01" name="harga_beli" class="form-control">
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
