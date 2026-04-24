@extends('layouts.app')
@section('title', 'Transaksi Obat Keluar')
@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Stok
        </div>
        <h2 class="page-title">
            Stok Keluar
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Stok Keluar</li>
            </ol>
        </nav>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
</div>
@endsection

@section('content')
<div class="container-fluid py-3" x-data="posApp()">
    <div class="row">
        {{-- ======================== KOLOM KIRI ======================== --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">💊 Pilih Obat</h5>
                    <input type="text" class="form-control form-control-sm w-50 text-dark" placeholder="Cari obat..." x-model="searchQuery" @input="currentPage = 1">
                </div>

                <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                    <template x-for="obat in paginatedObats" :key="obat.stok_id">
                        <div class="border-bottom d-flex justify-content-between align-items-center px-3 py-2"
                             :class="{'bg-light text-muted': obat.stok <= 0}">
                            <div>
                                <strong x-text="obat.nama + ' (Batch: ' + obat.batch + ')'"></strong><br>
                                <small>
                                    Harga: Rp <span x-text="obat.harga.toLocaleString('id-ID')"></span> |
                                    Stok: <span x-text="obat.stok"></span> | Dosis: <span x-text="obat.dosis"></span><br>
                                    <span :class="{'text-danger fw-bold': isExpiringSoon(obat.kadaluarsa)}">
                                        Kadaluarsa: <span x-text="obat.kadaluarsa"></span>
                                    </span>
                                </small>
                            </div>
                            <button class="btn btn-sm btn-success"
                                    @click="addItem(obat)"
                                    :disabled="obat.stok <= 0 || isExpired(obat.kadaluarsa)">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                    </template>
                    <div class="d-flex justify-content-between align-items-center p-2">
                        <button class="btn btn-sm btn-secondary"
                                @click="currentPage = Math.max(1, currentPage - 1)"
                                :disabled="currentPage === 1">
                            ‹ Sebelumnya
                        </button>

                        <span class="mx-2">Halaman 
                            <span x-text="currentPage"></span> / 
                            <span x-text="totalPages"></span>
                        </span>

                        <button class="btn btn-sm btn-secondary"
                                @click="currentPage = Math.min(totalPages, currentPage + 1)"
                                :disabled="currentPage === totalPages">
                            Berikutnya ›
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- ======================== KOLOM KANAN ======================== --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">🧾 Struk Transaksi</h5>
                </div>

                <div class="card-body">
                    {{-- Customer Section --}}
                    <div class="mb-3">
                        <label class="form-label">No HP Customer</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="08xxxx" x-model="customerPhone" @input="findCustomer">
                            <button class="btn btn-outline-primary" type="button" @click="createCustomer">+ Baru</button>
                        </div>
                        <template x-if="customerFound">
                            <div class="alert alert-success mt-2 p-2">
                                <strong x-text="customerFound.nama"></strong><br>
                                <small x-text="customerFound.alamat"></small>
                            </div>
                        </template>
                    </div>

                    {{-- Item List --}}
                    <div class="border rounded p-2 mb-3" style="max-height: 260px; overflow-y: auto;">
                        <template x-if="items.length === 0">
                            <p class="text-muted text-center my-3">Belum ada obat ditambahkan</p>
                        </template>

                        <template x-for="(item, index) in items" :key="index">
                            <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                                <div>
                                    <strong x-text="item.nama + ' (Batch: ' + item.batch + ')'"></strong><br>
                                    <small class="text-muted">
                                        Rp <span x-text="item.harga.toLocaleString('id-ID')"></span> |
                                        Stok Tersisa: <span x-text="item.stok"></span>
                                        Dosis: <span x-text="item.dosis"></span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <input type="number" min="1"
                                           class="form-control form-control-sm w-25 me-2 text-center"
                                           x-model.number="item.jumlah"
                                           @input="updateTotal"
                                           :max="item.stok">
                                    <span class="me-2" x-text="formatRupiah(item.harga * item.jumlah)"></span>
                                    <button class="btn btn-sm btn-danger" @click="removeItem(index)">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Summary --}}
                    <div class="border-top pt-2">
                        <h6 class="mb-1">Total:</h6>
                        <h3 class="text-primary" x-text="formatRupiah(totalHarga)"></h3>
                    </div>

                    <form action="{{ route('transaksi-obat.store') }}" method="POST" @submit.prevent="submitTransaction">
                        @csrf
                        <input type="hidden" name="customer_id" x-model="customerFound?.id">
                        <input type="hidden" name="items_json" :value="JSON.stringify(items)">

                        <!-- tambahkan ini -->
                        <input type="hidden" name="customer_nama" x-model="customerFound?.nama">
                        <input type="hidden" name="customer_telp" x-model="customerFound?.no_telp">
                        <input type="hidden" name="customer_alamat" x-model="customerFound?.alamat">
                        <input type="hidden" name="metode_pembayaran_id" x-model="metodePembayaran">
                        <input type="hidden" name="no_kartu" x-model="noKartu">

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select class="form-select" x-model="metodePembayaran" required>
                                <option value="">-- Pilih Metode --</option>
                                @foreach($metodePembayaran as $metode)
                                    <option value="{{ $metode->id }}">{{ $metode->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <template x-if="metodePembayaran == debitId">
                            <div class="mb-3">
                                <label class="form-label">No Kartu Debit</label>
                                <input type="text" class="form-control" placeholder="Masukkan nomor kartu" x-model="noKartu">
                            </div>
                        </template>


                        <button type="submit" class="btn btn-lg btn-primary w-100 mt-3" :disabled="loading">
                            <span x-show="!loading">💾 Simpan & Cetak</span>
                            <span x-show="loading">⏳ Menyimpan...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== ALPINE.JS SCRIPT ===================== --}}
<script>
function posApp() {
    return {
        allObats: @json($obats),
        customers: @json($customers),
        searchQuery: '',
        customerPhone: '',
        customerFound: null,
        items: [],
        totalHarga: 0,
        loading: false,
        metodePembayaran: '',
        noKartu: '',
        debitId: {{ $metodePembayaran->where('nama', 'Debit')->first()->id ?? 'null' }},
        currentPage: 1,
        itemsPerPage: 5,

        get filteredObats() {
            return this.allObats.filter(o =>
                o.nama.toLowerCase().includes(this.searchQuery.toLowerCase())
            );
        },

        get totalPages() {
            if (this.filteredObats.length === 0) return 1;
            return Math.ceil(this.filteredObats.length / this.itemsPerPage);
        },

        get paginatedObats() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.filteredObats.slice(start, start + this.itemsPerPage);
        },

        addItem(obat) {
            const existing = this.items.find(i => i.id === obat.id && i.batch === obat.batch);
            if (existing) {
                if (existing.jumlah < existing.stok) existing.jumlah++;
                else alert("⚠️ Stok batch ini sudah habis!");
            } else {
                if (obat.stok > 0 && !this.isExpired(obat.kadaluarsa))
                    this.items.push({
                        id: obat.id,
                        stok_id: obat.stok_id,
                        nama: obat.nama,
                        batch: obat.batch,
                        harga: obat.harga,
                        stok: obat.stok,
                        dosis: obat.dosis,
                        jumlah: 1,
                        kadaluarsa: obat.kadaluarsa
                    });
                else alert("⚠️ Stok kosong atau kadaluarsa!");
            }
            this.updateTotal();
        },

        removeItem(i) {
            this.items.splice(i, 1);
            this.updateTotal();
        },

        updateTotal() {
            this.totalHarga = this.items.reduce((sum, i) => sum + (i.harga * i.jumlah), 0);
        },

        formatRupiah(n) {
            return 'Rp ' + (n || 0).toLocaleString('id-ID');
        },

        findCustomer() {
            const hp = this.customerPhone.trim();
            this.customerFound = this.customers.find(c => c.no_telp === hp) || null;
        },

        createCustomer() {
            const nama = prompt("Masukkan nama customer baru:", "Umum");
            if (!nama || !this.customerPhone) return alert("Isi no HP dan nama terlebih dahulu!");
            const newCust = { 
                id: null, // null biar nanti server tahu ini customer baru
                nama: nama, 
                no_telp: this.customerPhone, 
                alamat: '-' 
            };
            this.customers.push(newCust);
            this.customerFound = newCust;
            alert("✅ Customer baru ditambahkan!");
        },

        isExpired(dateStr) {
            const [d, m, y] = dateStr.split('-');
            const exp = new Date(`${y}-${m}-${d}`);
            return exp < new Date();
        },

        isExpiringSoon(dateStr) {
            const [d, m, y] = dateStr.split('-');
            const exp = new Date(`${y}-${m}-${d}`);
            const diff = (exp - new Date()) / (1000 * 60 * 60 * 24);
            return diff <= 7 && diff >= 0;
        },

        async submitTransaction() {
            if (!this.customerFound) return alert("Pilih atau buat customer dulu!");
            if (this.items.length === 0) return alert("Belum ada item ditambahkan!");
            this.loading = true;
            document.querySelector('form').submit();
        }
    }
}
</script>
@endsection
