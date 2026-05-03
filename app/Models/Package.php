<?php

namespace App\Models;
use App\Models\PackageImage;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
protected $fillable = [
    'title',
    'description',
    'destination',
    'duration',
    'hotel_id',
    'has_flight',
    'has_transport',
    'price',
    'start_date',
    'end_date',
    'status'
];

    public function images()
{
    return $this->hasMany(PackageImage::class);
}

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}