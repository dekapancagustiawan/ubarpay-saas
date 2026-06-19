<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class Stok extends Model
{
    use HasFactory, HasApotek;

    protected $fillable = [
        'obat_id', 'batch', 'tanggal_kadaluarsa', 'jumlah', 'harga_beli', 'minimum_stok'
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

    public function scopeMenipis($query)
    {
        return $query->whereColumn('jumlah', '<', 'minimum_stok');
    }

    public function scopeAkanKadaluarsa($query, $hari = 30)
    {
        return $query->whereBetween('tanggal_kadaluarsa', [now(), now()->addDays($hari)]);
    }

    public function scopeKadaluarsa($query)
    {
        return $query->where('tanggal_kadaluarsa', '<', now());
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

}

