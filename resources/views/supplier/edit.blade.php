@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Edit Supplier — {{ $supplier->nama }}</h4>
        <a href="{{ route('supplier.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('supplier.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- <div class="mb-3">
                <label>Kode Supplier</label>
                <input type="text" name="kode" value="{{ $supplier->kode }}" class="form-control" readonly>
            </div> --}}

            <div class="mb-3">
                <label>Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $supplier->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $supplier->alamat) }}" 
                    class="form-control @error('alamat') is-invalid @enderror">
                @error('alamat') 
                    <div class="invalid-feedback">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" 
                    class="form-control @error('telepon') is-invalid @enderror">
                @error('telepon') 
                    <div class="invalid-feedback">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email') 
                    <div class="invalid-feedback">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-3">
                <label><input type="checkbox" name="is_active" value="1" {{ $supplier->is_active ? 'checked' : '' }}> Aktif</label>
            </div>

            <button class="btn btn-primary">💾 Update</button>
        </form>
    </div>
</div>
@endsection
