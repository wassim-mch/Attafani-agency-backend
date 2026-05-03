<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'flight_id',
        'hotel_id',
        'bus_id',
        'package_id',
        'seats',
        'start_date',
        'end_date',
        'total_price',
        'status'
    ];

    // ======================
    // USER
    // ======================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ======================
    // FLIGHT
    // ======================
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    // ======================
    // HOTEL
    // ======================
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // ======================
    // BUS
    // ======================
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    // ======================
    // PACKAGE
    // ======================
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}