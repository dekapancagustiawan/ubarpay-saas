<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiObat extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id', 'stok_id', 'tipe', 'jumlah', 'keterangan', 'user_id', 'harga_satuan', 'total_harga', 'customer_id', 'metode_pembayaran_id', 'no_kartu'
    ];

    public function metodePembayaran()
    {
        return $this->belongsTo(MetodePembayaran::class, 'metode_pembayaran_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
