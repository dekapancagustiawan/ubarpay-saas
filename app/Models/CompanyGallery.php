<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasApotek;

class CompanyGallery extends Model
{
    use HasFactory, HasApotek;

    protected $fillable = ['image', 'caption'];
}
