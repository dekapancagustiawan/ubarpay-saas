<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'apotek_id', 'status', 'trial_started_at', 'trial_ends_at'
    ];

    public function apotek()
    {
        return $this->belongsTo(Apotek::class);
    }
}
