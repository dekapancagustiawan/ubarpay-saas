@extends('layouts.app')
@section('title', 'Transaksi Obat Keluar')

@section('content')
<div class="container-fluid py-3" x-data="posApp()" @click.away="customerResults=[]">
    <div class="row">

        {{-- ================= KOLOM KIRI ================= --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between">
                    <h5>💊 Pilih Obat</h5>
                    <input class="form-control w-50 text-dark"
                           placeholder="Cari obat..."
                           x-model="searchQuery">
                </div>

                <div class="card-body p-0" style="max-height:500px; overflow:auto;">
                    <template x-for="obat in filteredObats" :key="obat.stok_id">
                        <div class="border-bottom px-3 py-2 d-flex justify-content-between">
                            <div>
                                <strong x-text="obat.nama"></strong><br>
                                <small>
                                    Rp <span x-text="obat.harga.toLocaleString('id-ID')"></span> |
                                    Stok: <span x-text="obat.stok"></span>
                                </small>
                            </div>
                            <button class="btn btn-sm btn-success"
                                    @click="addItem(obat)">
                                Tambah
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ================= KOLOM KANAN ================= --}}
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    🧾 Transaksi
                </div>

                <div class="card-body" style="overflow:visible;">

                    {{-- CUSTOMER --}}
                    <div class="mb-3 position-relative">
                        <label>Customer</label>

                        <div class="input-group">
                            <input class="form-control"
                                   placeholder="Cari nama / HP..."
                                   x-model="customerName"
                                   @input="searchCustomer"
                                   @focus="searchCustomer">

                            <button class="btn btn-outline-primary"
                                    @click="openAddCustomer">
                                + Baru
                            </button>
                        </div>

                        <template x-if="customerResults.length">
                            <div class="dropdown-custom">
                                <template x-for="cust in customerResults" :key="cust.id">
                                    <div class="dropdown-item-custom"
                                         @click="selectCustomer(cust)">
                                        <strong x-text="cust.nama"></strong><br>
                                        <small>
                                            📞 <span x-text="cust.no_telp"></span> |
                                            📍 <span x-text="cust.alamat"></span>
                                        </small>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="customerFound">
                            <div class="alert alert-success mt-2 p-2">
                                <strong x-text="customerFound.nama"></strong><br>
                                <small x-text="customerFound.no_telp"></small>
                            </div>
                        </template>

                        <template x-if="showAddCustomer">
                            <div class="card mt-2 p-3 border">
                                <h6>Tambah Customer</h6>

                                <input class="form-control mb-2"
                                       placeholder="Nama"
                                       x-model="newCustomer.nama">

                                <input class="form-control mb-2"
                                       placeholder="No HP"
                                       x-model="newCustomer.no_telp">

                                <input class="form-control mb-2"
                                       placeholder="Alamat"
                                       x-model="newCustomer.alamat">

                                <div class="d-flex gap-2">
                                    <button class="btn btn-success btn-sm"
                                            @click="saveCustomer">Simpan</button>
                                    <button class="btn btn-secondary btn-sm"
                                            @click="showAddCustomer=false">Batal</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- ITEM --}}
                    <div class="border p-2 mb-3" style="max-height:250px; overflow:auto;">
                        <template x-if="items.length===0">
                            <p class="text-muted text-center">Belum ada item</p>
                        </template>

                        <template x-for="(item,i) in items" :key="i">
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <strong x-text="item.nama"></strong><br>
                                    <small>
                                        Rp <span x-text="item.harga.toLocaleString('id-ID')"></span> |
                                        Stok: <span x-text="item.stok"></span>
                                    </small>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <input type="number"
                                           class="form-control form-control-sm text-center"
                                           style="width:70px"
                                           min="1"
                                           :max="item.stok"
                                           x-model.number="item.jumlah"
                                           @input="validateQty(item)">

                                    <span x-text="formatRupiah(item.harga * item.jumlah)"></span>

                                    <button class="btn btn-sm btn-danger"
                                            @click="removeItem(i)">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Total Item:</span>
                                <strong x-text="totalItems"></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Total Qty:</span>
                                <strong x-text="totalQty"></strong>
                            </div>
                            <div class="d-flex justify-content-between h4 text-primary">
                                <span>Total Harga:</span>
                                <strong x-text="formatRupiah(totalHarga)"></strong>
                            </div>
                        </div>
                    </div>

                    {{-- FORM --}}
                    <form action="{{ route('transaksi-obat.store') }}" method="POST" @submit.prevent="submitTransaction">
                        @csrf

                        <input type="hidden" name="customer_id" x-model="customerFound?.id">
                        <input type="hidden" name="items_json" :value="JSON.stringify(items)">
                        <input type="hidden" name="customer_nama" x-model="customerFound?.nama">
                        <input type="hidden" name="customer_telp" x-model="customerFound?.no_telp">
                        <input type="hidden" name="customer_alamat" x-model="customerFound?.alamat">

                        {{-- METODE PEMBAYARAN --}}
                        <div class="row g-2 mb-3">
                            <div class="col-md-12">
                                <label class="form-label small">Metode Pembayaran</label>
                                <select class="form-select" x-model="metodePembayaran">
                                    <option value="">-- Pilih --</option>
                                    @foreach($metodePembayaran as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <template x-if="metodePembayaran == debitId">
                                <div class="col-md-6">
                                    <label class="form-label small">No Kartu</label>
                                    <input class="form-control" placeholder="No Kartu" x-model="noKartu">
                                </div>
                            </template>
                        </div>

                        {{-- PEMBAYARAN TUNAI --}}
                        <template x-if="metodePembayaran == cashId">
                            <div class="mb-3">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small">Bayar (Cash)</label>
                                        <input type="number" class="form-control" x-model.number="bayar" @input="calculateChange">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Kembalian</label>
                                        <input type="text" class="form-control bg-white" readonly :value="formatRupiah(kembalian)">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <input type="hidden" name="metode_pembayaran_id" x-model="metodePembayaran">
                        <input type="hidden" name="no_kartu" x-model="noKartu">

                        <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm" :disabled="loading">
                            <span x-show="!loading">💾 Simpan & Cetak Struk</span>
                            <span x-show="loading">⏳ Memproses...</span>
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<style>
.dropdown-custom {
    position:absolute;
    width:100%;
    background:white;
    border:1px solid #ddd;
    border-radius:8px;
    margin-top:5px;
    z-index:9999;
    max-height:200px;
    overflow:auto;
}
.dropdown-item-custom {
    padding:10px;
    cursor:pointer;
}
.dropdown-item-custom:hover {
    background:#f1f5f9;
}
</style>

<script>
function posApp(){
return{
    allObats:@json($obats),
    customers:@json($customers),

    searchQuery:'',
    items:[],
    totalHarga:0,
    totalItems:0,
    totalQty:0,

    customerName:'',
    customerPhone:'',
    customerResults:[],
    customerFound:null,

    showAddCustomer:false,
    newCustomer:{nama:'',no_telp:'',alamat:''},

    metodePembayaran:'',
    noKartu:'',
    bayar:0,
    kembalian:0,
    loading:false,
    debitId: {{ $metodePembayaran->where('nama','Debit')->first()->id ?? 'null' }},
    cashId: {{ $metodePembayaran->where('nama','Tunai')->first()->id ?? 'null' }},

    get filteredObats(){
        return this.allObats.filter(o =>
            o.nama.toLowerCase().includes(this.searchQuery.toLowerCase())
        );
    },

    addItem(obat){
        let exist=this.items.find(i=>i.id===obat.id);
        if(exist){
            if(exist.jumlah < exist.stok) exist.jumlah++;
            else alert("Stok habis!");
        }else{
            this.items.push({...obat,jumlah:1});
        }
        this.updateTotal();
    },

    validateQty(item){
        if(item.jumlah < 1) item.jumlah=1;
        if(item.jumlah > item.stok){
            item.jumlah=item.stok;
            alert("Melebihi stok!");
        }
        this.updateTotal();
    },

    removeItem(i){
        this.items.splice(i,1);
        this.updateTotal();
    },

    updateTotal(){
        this.totalHarga=this.items.reduce((s,i)=>s+(i.harga*i.jumlah),0);
        this.totalItems=this.items.length;
        this.totalQty=this.items.reduce((s,i)=>s+parseInt(i.jumlah),0);
        this.calculateChange();
    },

    calculateChange(){
        if(this.metodePembayaran == this.cashId){
            this.kembalian = Math.max(0, this.bayar - this.totalHarga);
        } else {
            this.kembalian = 0;
        }
    },

    formatRupiah(n){
        return 'Rp '+(n||0).toLocaleString('id-ID');
    },

    searchCustomer(){
        let k=this.customerName.toLowerCase();
        if(!k){this.customerResults=[];return;}
        this.customerResults=this.customers
        .filter(c=>c.nama.toLowerCase().includes(k)||c.no_telp.includes(k))
        .slice(0,5);
    },

    selectCustomer(c){
        this.customerFound=c;
        this.customerName=c.nama;
        this.customerPhone=c.no_telp;
        this.customerResults=[];
    },

    openAddCustomer(){
        this.customerResults=[];
        this.showAddCustomer=true;
        this.newCustomer.nama=this.customerName||'';
    },

    saveCustomer(){
        if(!this.newCustomer.nama||!this.newCustomer.no_telp){
            return alert('Nama & HP wajib');
        }
        if(this.customers.find(c=>c.no_telp===this.newCustomer.no_telp)){
            return alert('HP sudah ada');
        }
        let c={id:null,...this.newCustomer};
        this.customers.push(c);
        this.selectCustomer(c);
        this.showAddCustomer=false;
        this.newCustomer={nama:'',no_telp:'',alamat:''};
    },

    submitTransaction(){
        if(!this.customerFound)return alert('Pilih customer!');
        if(!this.items.length)return alert('Belum ada item!');
        if(!this.metodePembayaran)return alert('Pilih metode pembayaran!');
        if(this.metodePembayaran==this.debitId && !this.noKartu){
            return alert('Isi no kartu!');
        }
        if(this.metodePembayaran==this.cashId && this.bayar < this.totalHarga){
            return alert('Uang bayar kurang!');
        }
        this.loading = true;
        this.$root.querySelector('form').submit();
    }
}}
</script>
@endsection