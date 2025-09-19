<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index() {
        return response()->json(City::with('country')->get());
    }

    public function store(Request $request) {
        $city = City::create($request->only(['country_id','name']));
        return response()->json($city, 201);
    }

    public function show($id) {
        return response()->json(City::with('country')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $city = City::findOrFail($id);
        $city->update($request->only(['name']));
        return response()->json($city);
    }

    public function destroy($id) {
        City::destroy($id);
        return response()->json(['message' => 'City deleted']);
    }
}
