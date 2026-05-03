<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
        'company',
        'departure_city',
        'arrival_city',
        'departure_time',
        'description',
        'price',
        'available_seats',
        'status'
    ];

    public function images()
    {
        return $this->hasMany(BusImage::class);
    }
    
}