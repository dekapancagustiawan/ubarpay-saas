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
        'plan_id',
        'plan_name',
        'invoice_number',
        'amount',
        'status',
        'payment_receipt',
        'payment_method',
        'paid_requested_at',
        'approved_at',
        'approved_by',
        'notes',
    ];

    protected $casts = [
        'paid_requested_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function license()
    {
        return $this->belongsTo(License::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
