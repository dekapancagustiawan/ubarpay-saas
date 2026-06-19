<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class Obat extends Model
{
    use HasFactory, HasApotek;

    protected $fillable = [
        'kategori_id', 'kode', 'nama', 'jenis', 'dosis', 'harga', 'supplier_id', 'deskripsi'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriObat::class, 'kategori_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiObat::class);
    }

    // Total stok semua batch
    public function getTotalStokAttribute()
    {
        return $this->stoks->sum('jumlah');
    }
}
