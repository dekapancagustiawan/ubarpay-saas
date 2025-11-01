@extends('layouts.app')

@section('content')
<div class="container">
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
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Catat Stok Keluar</h4>
            <a href="{{ route('stok.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('stok.storeKeluar') }}">
                @csrf
                
                <div class="mb-3">
                    <label>Customer</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customer as $cus)
                            <option value="{{ $cus->id }}" {{ old('customer_id') == $cus->id ? 'selected' : '' }}>{{ $cus->nama }}</option>
                        @endforeach
                    </select>
                </div>
        
                <div class="mb-3">
                    <label>Obat</label>
                    <select name="obat_id" id="obatSelect" class="form-control" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach($obats as $obat)
                            <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }} >{{ $obat->nama }}</option>
                        @endforeach
                    </select>
                </div>
        
                <div class="mb-3">
                    <label>Pilih Batch</label>
                    <select name="stok_id" id="stokSelect" class="form-control" required>
                        <option value="">-- Pilih Batch --</option>
                    </select>
                </div>
        
                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah') }}" class="form-control" required>
                </div>
        
                <div class="mb-3">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control">
                </div>
        
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>

<script>
const obats = @json($obats);

document.getElementById('obatSelect').addEventListener('change', function() {
    const obatId = this.value;
    const stokSelect = document.getElementById('stokSelect');
    stokSelect.innerHTML = '<option value="">-- Pilih Batch --</option>';

    const selected = obats.find(o => o.id == obatId);
    if (selected && selected.stoks.length > 0) {
        selected.stoks.forEach(stok => {
            stokSelect.innerHTML += `<option value="${stok.id}">${stok.batch} - exp: ${stok.tanggal_kadaluarsa} (stok: ${stok.jumlah})</option>`;
        });
    }
});
</script>
@endsection
