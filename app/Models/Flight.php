<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
       protected $fillable = [
        'airline',
        'departure_city',
        'arrival_city',
        'departure_time',
        'arrival_time',
        'price',
        'available_seats',
        'status'
    ];
    public function bookings()
{
    return $this->hasMany(\App\Models\Booking::class);
}
}
