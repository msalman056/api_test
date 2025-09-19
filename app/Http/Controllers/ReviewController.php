<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index() {
        return response()->json(Review::with(['user','course'])->get());
    }

    public function store(Request $request) {
        $review = Review::create($request->only(['user_id','course_id','rating','comment']));
        return response()->json($review, 201);
    }

    public function show($id) {
        return response()->json(Review::with(['user','course'])->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $review = Review::findOrFail($id);
        $review->update($request->only(['rating','comment']));
        return response()->json($review);
    }

    public function destroy($id) {
        Review::destroy($id);
        return response()->json(['message' => 'Review deleted']);
    }
}
