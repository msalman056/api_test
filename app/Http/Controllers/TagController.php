<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index() {
        return response()->json(Tag::with('lessons')->get());
    }

    public function store(Request $request) {
        $tag = Tag::create($request->only(['name']));
        return response()->json($tag, 201);
    }

    public function show($id) {
        return response()->json(Tag::with('lessons')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $tag = Tag::findOrFail($id);
        $tag->update($request->only(['name']));
        return response()->json($tag);
    }

    public function destroy($id) {
        Tag::destroy($id);
        return response()->json(['message' => 'Tag deleted']);
    }
}
