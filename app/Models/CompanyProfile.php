<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class CompanyProfile extends Model
{
    use HasFactory, HasApotek;

    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'email',
        'logo',
        'hero_image',
        'map_embed',
        'is_public',
        'tagline',
        'operating_hours',
        'whatsapp_number',
        'facebook_url',
        'instagram_url',
        'featured_products'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'featured_products' => 'array',
    ];
}
