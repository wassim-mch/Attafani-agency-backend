<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\HotelImage;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    // 🔥 LISTE
    public function index()
    {
        return response()->json(
            Hotel::with('images')->latest()->get()
        );
    }

    // 🔥 CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'city' => 'required',
            'stars' => 'required|integer|min:1|max:5',
            'price_per_night' => 'required|numeric',
            'available_rooms' => 'required|integer',
            'description' => 'nullable',
            'status' => 'required',
            'services' => 'nullable',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp'
        ]);

        $hotel = Hotel::create([
            'name' => $data['name'],
            'city' => $data['city'],
            'stars' => $data['stars'],
            'price_per_night' => $data['price_per_night'],
            'available_rooms' => $data['available_rooms'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
            'services' => $request->services
    ? json_decode($request->services, true)
    : []
        ]);

        // 📸 IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('hotels', 'public');

                HotelImage::create([
                    'hotel_id' => $hotel->id,
                    'path' => $path
                ]);
            }
        }

        return response()->json([
            'message' => 'Hotel created',
            'data' => $hotel->load('images')
        ]);
    }

    // 🔥 SHOW
    public function show($id)
    {
        return response()->json(
            Hotel::with('images')->findOrFail($id)
        );
    }

    // 🔥 UPDATE
    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes',
            'city' => 'sometimes',
            'stars' => 'sometimes|integer|min:1|max:5',
            'price_per_night' => 'sometimes|numeric',
            'available_rooms' => 'sometimes|integer',
            'description' => 'nullable',
            'status' => 'sometimes',
            'services' => 'nullable',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp'
        ]);

        $hotel->update([
    'name' => $data['name'] ?? $hotel->name,
    'city' => $data['city'] ?? $hotel->city,
    'stars' => $data['stars'] ?? $hotel->stars,
    'price_per_night' => $data['price_per_night'] ?? $hotel->price_per_night,
    'available_rooms' => $data['available_rooms'] ?? $hotel->available_rooms,
    'description' => $data['description'] ?? $hotel->description,
    'status' => $data['status'] ?? $hotel->status,

    'services' => $request->has('services')
    ? json_decode($request->input('services'), true)
    : $hotel->services,
]);

        // 📸 AJOUT NOUVELLES IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('hotels', 'public');

                HotelImage::create([
                    'hotel_id' => $hotel->id,
                    'path' => $path
                ]);
            }
        }

        return response()->json([
            'message' => 'Hotel updated',
            'data' => $hotel->load('images')
        ]);
    }

    // 🔥 DELETE HOTEL
    public function destroy($id)
    {
        $hotel = Hotel::with('images')->findOrFail($id);

        foreach ($hotel->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        $hotel->delete();

        return response()->json([
            'message' => 'Hotel deleted'
        ]);
    }

    // 🔥 DELETE IMAGE
    public function deleteImage($id)
    {
        $image = HotelImage::findOrFail($id);

        Storage::disk('public')->delete($image->path);

        $image->delete();

        return response()->json([
            'message' => 'Image deleted'
        ]);
    }
}