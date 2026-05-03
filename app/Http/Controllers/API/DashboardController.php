<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            "users_total" => User::count(),
            "users_active" => User::whereNotNull('email_verified_at')->count(),
            "users_banned" => User::where('role', 'banned')->count(),

            "bookings_total" => Booking::count(),
            "bookings_pending" => Booking::where('status', 'pending')->count(),
            "bookings_confirmed" => Booking::where('status', 'confirmed')->count(),
            "bookings_cancelled" => Booking::where('status', 'cancelled')->count(),

            "revenue_total" => Booking::sum('total_price'),
        ]);
    }
}