<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['nama', 'alamat', 'no_telp', 'email'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiObat::class);
    }
}
