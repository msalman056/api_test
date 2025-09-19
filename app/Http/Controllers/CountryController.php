<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index() {
        return response()->json(Country::with('cities')->get());
    }

    public function store(Request $request) {
        $country = Country::create($request->only(['name']));
        return response()->json($country, 201);
    }

    public function show($id) {
        return response()->json(Country::with('cities')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $country = Country::findOrFail($id);
        $country->update($request->only(['name']));
        return response()->json($country);
    }

    public function destroy($id) {
        Country::destroy($id);
        return response()->json(['message' => 'Country deleted']);
    }
}
