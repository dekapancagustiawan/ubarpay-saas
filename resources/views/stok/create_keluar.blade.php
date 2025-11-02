@extends('layouts.app')

@section('content')
<div class="container" x-data="transaksiApp()">
    <h4 class="mb-3">🧾 Transaksi Obat Keluar</h4>

    <template x-if="errorMsg">
        <div class="alert alert-danger" x-text="errorMsg"></div>
    </template>

    <form action="{{ route('transaksi-obat.store') }}" method="POST" @submit.prevent="validateAndSubmit">
        @csrf

        {{-- Customer --}}
        <div class="card mb-3 p-3">
            <h6>👤 Data Customer</h6>
            <select name="customer_id" class="form-control" x-model="selectedCustomer" @change="updateCustomer">
                <option value="">-- Pilih Customer --</option>
                @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->nama }}</option>
                @endforeach
            </select>

            <template x-if="customerDetail">
                <div class="bg-light p-3 mt-2 rounded">
                    <strong>Nama:</strong> <span x-text="customerDetail.nama"></span><br>
                    <strong>Alamat:</strong> <span x-text="customerDetail.alamat"></span><br>
                    <strong>Telepon:</strong> <span x-text="customerDetail.no_telp"></span>
                </div>
            </template>
        </div>

        {{-- Obat --}}
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6>💊 Daftar Obat</h6>
                <button type="button" class="btn btn-success btn-sm" @click="addItem">+ Tambah Obat</button>
            </div>

            <template x-for="(item, index) in items" :key="index">
                <div class="border rounded p-3 mb-2 bg-white shadow-sm">
                    <div class="row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label>Obat</label>
                            <select x-model="item.obat_id" class="form-control" @change="loadBatches(index)">
                                <option value="">-- Pilih Obat --</option>
                                @foreach($obats as $obat)
                                <option value="{{ $obat->id }}" data-harga="{{ $obat->harga }}">{{ $obat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>Batch</label>
                            <select x-model="item.stok_id" class="form-control" @change="updateStockInfo(index)">
                                <option value="">-- Pilih Batch --</option>
                                <template x-for="stok in item.batches" :key="stok.id">
                                <option :value="stok.id" x-text="`${stok.batch} (Exp: ${stok.tanggal_kadaluarsa}, Sisa: ${stok.jumlah})`"></option>
                                </template>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label>Jumlah</label>
                            <input type="number" class="form-control" min="1" x-model="item.jumlah" @input="updateSummary">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label>Harga (Rp)</label>
                            <input type="text" class="form-control" readonly x-model="item.harga">
                        </div>
                        <div class="col-md-1 mb-2">
                            <label>Total</label>
                            <div x-text="formatRupiah(item.harga * item.jumlah)"></div>
                        </div>
                        <div class="col-md-1 mb-2">
                            <button type="button" class="btn btn-danger btn-sm" @click="removeItem(index)">×</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Ringkasan --}}
        <div class="card mt-3 p-3 bg-light">
        <h6>📊 Ringkasan</h6>
        <p>Jumlah Item: <strong x-text="items.length"></strong></p>
        <p>Total Harga: <strong x-text="formatRupiah(totalHarga)"></strong></p>
        </div>

        <input type="hidden" name="items_json" x-model="JSON.stringify(items)">

        <div class="text-end mt-3">
        <button type="submit" class="btn btn-primary" :disabled="loading">
            <span x-show="!loading">💾 Simpan & Cetak Struk</span>
            <span x-show="loading">⏳ Menyimpan...</span>
        </button>
        </div>
    </form>
</div>

<script>
function transaksiApp() {
    return {
        customers: @json($customers),
        allObats: @json($obats),
        selectedCustomer: '',
        customerDetail: null,
        items: [],
        totalHarga: 0,
        errorMsg: '',
        loading: false,

        updateCustomer() {
            this.customerDetail = this.customers.find(c => c.id == this.selectedCustomer) || null;
        },
        addItem() {
            this.items.push({ obat_id: '', stok_id: '', jumlah: 1, harga: 0, batches: [], maxStok: null });
        },
        removeItem(i) {
            this.items.splice(i, 1); this.updateSummary();
        },
        loadBatches(i) {
            const obat = this.allObats.find(o => o.id == this.items[i].obat_id);
            this.items[i].batches = obat?.stoks || [];
            this.items[i].harga = obat?.harga || 0;
            this.updateSummary();
        },
        updateStockInfo(i) {
            const stok = this.items[i].batches.find(s => s.id == this.items[i].stok_id);
            this.items[i].maxStok = stok?.jumlah || null;
        },
        updateSummary() {
            this.totalHarga = this.items.reduce((sum, i) => sum + ((i.harga || 0) * (parseInt(i.jumlah) || 0)), 0);
        },
        formatRupiah(n) {
            return 'Rp ' + (n || 0).toLocaleString('id-ID');
        },
        validateAndSubmit() {
            if (!this.selectedCustomer) return this.errorMsg = 'Pilih customer terlebih dahulu.';
            if (this.items.length == 0) return this.errorMsg = 'Tambahkan minimal 1 obat.';
            for (let i of this.items) {
                if (!i.obat_id || !i.stok_id) return this.errorMsg = 'Obat atau batch belum dipilih.';
                if (i.jumlah < 1) return this.errorMsg = 'Jumlah obat tidak valid.';
                if (i.maxStok && i.jumlah > i.maxStok) return this.errorMsg = 'Stok tidak cukup.';
            }
            this.loading = true;
            document.querySelector('form').submit();
        }
    }
}
</script>
@endsection
