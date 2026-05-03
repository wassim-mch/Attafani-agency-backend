<?php

namespace App\Http\Controllers\API;

use App\Models\Package;
use App\Models\PackageImage;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    // 📦 LIST
    public function index()
    {
        return Package::with(['images','flight','hotel','bus'])
            ->latest()
            ->get();
    }

    // 📦 SHOW
    public function show($id)
    {
        return Package::with(['images','flight','hotel','bus'])
            ->findOrFail($id);
    }

    // 🛠 CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'hotel_id' => 'nullable|exists:hotels,id',

            'destination' => 'nullable|string',
            'duration' => 'nullable|string',

            'has_flight' => 'nullable',
            'has_transport' => 'nullable',

            'price' => 'required|numeric',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'status' => 'required|string',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp'
        ]);

        // 🔥 FIX BOOLEAN PROPERLY
        $data['has_flight'] = $request->boolean('has_flight');
        $data['has_transport'] = $request->boolean('has_transport');

        $package = Package::create($data);

        // 📸 IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('packages', 'public');

                PackageImage::create([
                    'package_id' => $package->id,
                    'path' => $path
                ]);
            }
        }

        return response()->json([
            'message' => 'Package created',
            'data' => $package->load('images','flight','hotel','bus')
        ]);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes',
            'description' => 'nullable',
            'hotel_id' => 'nullable|exists:hotels,id',

            'destination' => 'nullable|string',
            'duration' => 'nullable|string',

            'has_flight' => 'nullable',
            'has_transport' => 'nullable',

            'price' => 'required|numeric',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'status' => 'required|in:actif,complet,inactif',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp'
        ]);

        // 🔥 FIX BOOLEAN
        $data['has_flight'] = $request->boolean('has_flight');
        $data['has_transport'] = $request->boolean('has_transport');

        $package->update($data);

        // 📸 ADD IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('packages', 'public');

                PackageImage::create([
                    'package_id' => $package->id,
                    'path' => $path
                ]);
            }
        }

        return response()->json([
            'message' => 'Package updated',
            'data' => $package->load('images','flight','hotel','bus')
        ]);
    }

    // ❌ DELETE
    public function destroy($id)
    {
        $package = Package::with('images')->findOrFail($id);

        foreach ($package->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        $package->delete();

        return response()->json([
            'message' => 'Package deleted'
        ]);
    }
}