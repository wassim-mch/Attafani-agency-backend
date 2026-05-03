<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Hotel;
use App\Models\Bus;
use App\Models\Package;

class BookingController extends Controller
{
    // =========================
    // CREATE BOOKING (ADMIN / USER)
    // =========================
    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_id' => 'nullable|exists:flights,id',
            'hotel_id' => 'nullable|exists:hotels,id',
            'bus_id' => 'nullable|exists:buses,id',
            'package_id' => 'nullable|exists:packages,id',

            'seats' => 'nullable|integer|min:1',

            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',

            'status' => 'nullable|string'
        ]);

        $user = $request->user();

        $total = 0;

        // =========================
        // PRICE CALCULATION
        // =========================

        // ✈️ Flight
        if (!empty($data['flight_id'])) {
            $flight = Flight::find($data['flight_id']);
            $total += $flight->price * ($data['seats'] ?? 1);
        }

        // 🏨 Hotel (prix par nuit)
        if (!empty($data['hotel_id'])) {
            $hotel = Hotel::find($data['hotel_id']);

            if (!empty($data['start_date']) && !empty($data['end_date'])) {
                $days = max(1, (strtotime($data['end_date']) - strtotime($data['start_date'])) / 86400);
                $total += $hotel->price_per_night * $days;
            }
        }

        // 🚌 Bus
        if (!empty($data['bus_id'])) {
            $bus = Bus::find($data['bus_id']);
            $total += $bus->price ?? 0;
        }

        // 📦 Package (override total if package selected)
        if (!empty($data['package_id'])) {
            $package = Package::find($data['package_id']);
            $total = $package->price;
        }

        // =========================
        // CREATE BOOKING
        // =========================
        $booking = Booking::create([
            'user_id' => $user->id,

            'flight_id' => $data['flight_id'] ?? null,
            'hotel_id' => $data['hotel_id'] ?? null,
            'bus_id' => $data['bus_id'] ?? null,
            'package_id' => $data['package_id'] ?? null,

            'seats' => $data['seats'] ?? 1,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,

            'total_price' => $total,

            'status' => $data['status'] ?? 'pending',
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'data' => $booking->load('flight', 'hotel', 'bus', 'package')
        ]);
    }
    // =========================
// UPDATE (ADMIN)
// =========================
public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled'
    ]);

    $booking = Booking::findOrFail($id);

    $booking->update([
        'status' => $request->status
    ]);

    return response()->json([
        'message' => 'Booking updated',
        'data' => $booking
    ]);
}

    // =========================
    // USER BOOKINGS
    // =========================
    public function myBookings(Request $request)
{
    return response()->json([
        'success' => true,
        'data' => Booking::with(['flight', 'hotel', 'bus', 'package'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
    ]);
}

    // =========================
    // ADMIN: ALL BOOKINGS
    // =========================
    public function index()
    {
        return Booking::with(['user', 'flight', 'hotel', 'bus', 'package'])
            ->latest()
            ->get();
    }

    // =========================
    // SHOW ONE BOOKING
    // =========================
    public function show($id)
{
    return Booking::with(['user', 'flight', 'hotel', 'bus', 'package'])
        ->findOrFail($id);
}

    // =========================
    // UPDATE STATUS (ADMIN)
    // =========================
   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled'
    ]);

    $booking = Booking::findOrFail($id);

    $booking->update([
        'status' => $request->status
    ]);

    return response()->json([
        'message' => 'Status updated',
        'data' => $booking->load('flight', 'hotel', 'bus', 'package')
    ]);
}
    // =========================
    // DELETE BOOKING
    // =========================
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted'
        ]);
    }
}