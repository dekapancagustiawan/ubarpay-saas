<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $fillable = [
        'kode', 'nama', 'jenis', 'dosis', 'harga_jual', 'harga_beli',
        'supplier_id', 'stok', 'min_stok', 'kadaluarsa', 'is_active'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stokLogs()
    {
        return $this->hasMany(StokLog::class);
    }
}
