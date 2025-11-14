@extends('layouts.app')

@section('content')
<div class="card">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Tambah Obat Baru</h4>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Obat <span class="text-danger">*</span></label>
                    <input type="text" name="kode" value="{{ old('kode') }}" class="form-control @error('kode') is-invalid @enderror">
                    @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nama Obat <span class="text-danger">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }} >{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Jenis</label>
                    <input type="text" name="jenis" value="{{ old('jenis') }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Dosis</label>
                    <input type="text" name="dosis" value="{{ old('dosis') }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" value="{{ old('harga') }}" step="0.01" class="form-control @error('harga') is-invalid @enderror">
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- <div class="col-md-6 mb-3">
                    <label>Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli') }}" step="0.01" class="form-control">
                </div> --}}

                <div class="col-md-6 mb-3">
                <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- <div class="col-md-3 mb-3">
                    <label>Stok Awal</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Stok Minimum</label>
                    <input type="number" name="min_stok" value="{{ old('min_stok', 10) }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tanggal Kadaluarsa</label>
                    <input type="date" name="kadaluarsa" value="{{ old('kadaluarsa') }}" class="form-control">
                </div> --}}

                <div class="col-md-12 mb 3">
                    <label>Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Status</label><br>
                    <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}> Aktif</label>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
