<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'city',
        'stars',
        'price_per_night',
        'available_rooms',
        'description',
        'services',
        'status'
    ];

    protected $casts = [
        'services' => 'array'
    ];

    public function images()
    {
        return $this->hasMany(HotelImage::class);
    }
}
