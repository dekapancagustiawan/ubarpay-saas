<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id', 'batch', 'tanggal_kadaluarsa', 'jumlah', 'harga_beli'
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiObat::class);
    }
}

