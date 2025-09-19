<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    // Get all addresses
    public function index()
    {
        return response()->json(Address::all(), 200);
    }

    // Store a new address
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'city_id' => 'required|exists:cities,id',
            'street' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
        ]);

        $address = Address::create([
            'user_id' => $request->user_id,
            'city_id' => $request->city_id,
            'street' => $request->street,
            'postal_code' => $request->postal_code
        ]);

        return response()->json([
            'message' => 'Address created successfully',
            'data' => $address
        ], 201); // ✅ return 201 CREATED
    }

    // Show a single address
    public function show($id)
    {
        $address = Address::findOrFail($id);
        return response()->json($address, 200);
    }

    // Update an address
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'street' => 'sometimes|string|max:255',
            'postal_code' => 'sometimes|string|max:20',
            'city_id' => 'sometimes|exists:cities,id',
        ]);

        $address = Address::findOrFail($id);
        $address->update($validated);

        return response()->json([
            'message' => 'Address updated successfully',
            'data' => $address
        ], 200);
    }

    // Delete an address
    public function destroy($id)
    {
        $address = Address::findOrFail($id);
        $address->delete();

        return response()->json(['message' => 'Address deleted successfully'], 200);
    }
}
