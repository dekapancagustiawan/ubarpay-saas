<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiObat extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id', 'stok_id', 'tipe', 'jumlah', 'keterangan', 'user_id'
    ];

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
