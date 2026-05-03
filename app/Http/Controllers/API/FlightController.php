<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    // 🔹 Liste des vols
    public function index()
    {
        return response()->json(Flight::latest()->get());
    }

    // 🔹 Ajouter vol (Admin)
    public function store(Request $request)
    {
        $request->validate([
    'airline' => 'required',
    'departure_city' => 'required',
    'arrival_city' => 'required',
    'departure_time' => 'required|date',
    'arrival_time' => 'required|date',
    'price' => 'required|numeric',
    'available_seats' => 'required|integer', // ✅ virgule ici
    'status' => 'required|in:actif,complet,annulé'
]);

        $flight = Flight::create($request->all());

        return response()->json([
            'message' => 'Flight created',
            'data' => $flight
        ]);
    }

    // 🔹 Détail vol
    public function show($id)
    {
        return response()->json(Flight::findOrFail($id));
    }

    // 🔹 Modifier
    public function update(Request $request, $id)
{
    $flight = Flight::findOrFail($id);

    $validated = $request->validate([
        'airline' => 'required',
        'departure_city' => 'required',
        'arrival_city' => 'required',
        'departure_time' => 'required|date',
        'arrival_time' => 'required|date',
        'price' => 'required|numeric',
        'available_seats' => 'required|integer',
        'status' => 'required|in:actif,complet,annulé',
    ]);

    $flight->update($validated);

    return response()->json([
        'message' => 'Flight updated',
        'data' => $flight
    ]);
}

    // 🔹 Supprimer
    public function destroy($id)
    {
        Flight::destroy($id);

        return response()->json([
            'message' => 'Flight deleted'
        ]);
    }
}