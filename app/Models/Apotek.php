<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Apotek extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'apotek_users')->withTimestamps();
    }

    public function owner()
    {
        return $this->belongsToMany(User::class, 'apotek_users')
            ->wherePivot('role', 'owner')
            ->withTimestamps();
    }

    public function getOwnerUserAttribute()
    {
        if ($this->relationLoaded('users')) {
            return $this->users->where('pivot.role', 'owner')->first() ?? $this->users->first();
        }
        return $this->users()->wherePivot('role', 'owner')->first() ?? $this->users()->first();
    }

    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    public function activeLicense()
    {
        return $this->hasOne(License::class)->whereIn('status', ['trial', 'active'])->latest();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(InAppNotification::class);
    }
}
