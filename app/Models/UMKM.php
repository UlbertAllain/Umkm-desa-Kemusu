<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UMKM extends Model
{
    use HasFactory;

    protected $table = 'umkms';    

    protected $fillable = ['name', 'owner', 'product', 'location', 'contact', 'image_url', 'is_featured', 'latitude',
    'longitude',
    'google_maps_url'];
}
