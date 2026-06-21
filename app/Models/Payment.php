<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasApotek;

class Payment extends Model
{
    use HasFactory, SoftDeletes, HasApotek;

    protected $fillable = [
        'apotek_id',
        'license_id',
        'plan_name',
        'amount',
        'status',
        'payment_receipt',
        'payment_method',
    ];

    public function license()
    {
        return $this->belongsTo(License::class);
    }
}
