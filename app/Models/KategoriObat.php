<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class KategoriObat extends Model
{
    use HasApotek;

    protected $fillable = ['nama', 'deskripsi'];

    public function obats()
    {
        return $this->hasMany(Obat::class, 'kategori_id');
    }
}
