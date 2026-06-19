<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class MetodePembayaran extends Model
{
    use HasFactory, HasApotek;

    protected $table = 'metode_pembayaran';
    protected $fillable = ['nama', 'deskripsi'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiObat::class, 'metode_pembayaran_id');
    }
}
