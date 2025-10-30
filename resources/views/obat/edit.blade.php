@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Edit Obat — {{ $obat->nama }}</h4>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.update', $obat) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Kode Obat</label>
                <input type="text" name="kode" value="{{ old('kode', $obat->kode) }}" class="form-control" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $obat->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Jenis</label>
                <input type="text" name="jenis" value="{{ old('jenis', $obat->jenis) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Dosis</label>
                <input type="text" name="dosis" value="{{ old('dosis', $obat->dosis) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Harga Jual (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual', $obat->harga_jual) }}" step="0.01" class="form-control @error('harga_jual') is-invalid @enderror">
                @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli', $obat->harga_beli) }}" step="0.01" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $obat->supplier_id) == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $obat->stok) }}" class="form-control" readonly>
                <small class="text-muted">Gunakan menu stok masuk/keluar untuk ubah stok.</small>
            </div>

            <div class="col-md-3 mb-3">
                <label>Stok Minimum</label>
                <input type="number" name="min_stok" value="{{ old('min_stok', $obat->min_stok) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="kadaluarsa" value="{{ old('kadaluarsa', $obat->kadaluarsa) }}" class="form-control">
            </div>

            <div class="col-md-12 mb-3">
                <label>Status</label><br>
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $obat->is_active) ? 'checked' : '' }}> Aktif</label>
            </div>
        </div>

            <div class="mt-3">
                <button class="btn btn-primary">💾 Update</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
