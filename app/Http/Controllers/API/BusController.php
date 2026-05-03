<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bus;
use App\Models\BusImage;
use Illuminate\Support\Facades\Storage;

class BusController extends Controller
{
    // 🔥 LISTE
    public function index()
    {
        return response()->json(
            Bus::with('images')->latest()->get()
        );
    }

    // 🔥 CREATE
    public function store(Request $request)
{
    $data = $request->validate([
        'company' => 'required',
        'departure_city' => 'required',
        'arrival_city' => 'required',
        'departure_time' => 'required',
        'price' => 'required|numeric',
        'available_seats' => 'required|integer',
        'description' => 'nullable',
        'status' => 'required',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp'
    ]);

    // 🚀 CREATE BUS (SANS images)
    $bus = Bus::create([
        'company' => $data['company'],
        'departure_city' => $data['departure_city'],
        'arrival_city' => $data['arrival_city'],
        'departure_time' => $data['departure_time'],
        'price' => $data['price'],
        'available_seats' => $data['available_seats'],
        'description' => $data['description'] ?? null,
        'status' => $data['status'],
    ]);

    // 📸 IMAGES (COMME HOTEL)
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('buses', 'public');

            BusImage::create([
                'bus_id' => $bus->id,
                'path' => $path
            ]);
        }
    }

    return response()->json([
        'message' => 'Bus created',
        'data' => $bus->load('images')
    ]);
}

    // 🔥 SHOW
    public function show($id)
    {
        return Bus::with('images')->findOrFail($id);
    }

    // 🔥 UPDATE
    public function update(Request $request, $id)
{
    $bus = Bus::findOrFail($id);

    $data = $request->validate([
        'company' => 'sometimes',
        'departure_city' => 'sometimes',
        'arrival_city' => 'sometimes',
        'departure_time' => 'sometimes',
        'price' => 'sometimes|numeric',
        'available_seats' => 'sometimes|integer',
        'description' => 'nullable',
        'status' => 'sometimes',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp'
    ]);

    $bus->update([
        'company' => $data['company'] ?? $bus->company,
        'departure_city' => $data['departure_city'] ?? $bus->departure_city,
        'arrival_city' => $data['arrival_city'] ?? $bus->arrival_city,
        'departure_time' => $data['departure_time'] ?? $bus->departure_time,
        'price' => $data['price'] ?? $bus->price,
        'available_seats' => $data['available_seats'] ?? $bus->available_seats,
        'description' => $data['description'] ?? $bus->description,
        'status' => $data['status'] ?? $bus->status,
    ]);

    // 📸 IMAGES
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('buses', 'public');

            BusImage::create([
                'bus_id' => $bus->id,
                'path' => $path
            ]);
        }
    }

    return response()->json([
        'message' => 'Bus updated',
        'data' => $bus->load('images')
    ]);
}
    // 🔥 DELETE
    public function destroy($id)
    {
        $bus = Bus::with('images')->findOrFail($id);

        foreach ($bus->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        $bus->delete();

        return response()->json([
            'message' => 'Bus deleted'
        ]);
    }
}