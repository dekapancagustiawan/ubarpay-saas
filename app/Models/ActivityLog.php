<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class ActivityLog extends Model
{
    use HasApotek;

    protected $fillable = [
        'user_id',
        'method',
        'route',
        'url',
        'ip',
        'user_agent',
        'description',
        'payload',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

