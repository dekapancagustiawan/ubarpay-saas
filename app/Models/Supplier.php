<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class Supplier extends Model
{
    use HasApotek;

    protected $fillable = ['nama', 'alamat', 'telepon', 'email'];

    public function obats()
    {
        return $this->hasMany(Obat::class);
    }
}
