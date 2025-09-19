<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index() {
        return response()->json(Comment::with('user')->get());
    }

    public function store(Request $request) {
        $comment = Comment::create($request->only(['user_id','commentable_id','commentable_type','body']));
        return response()->json($comment, 201);
    }

    public function show($id) {
        return response()->json(Comment::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $comment = Comment::findOrFail($id);
        $comment->update($request->only(['body']));
        return response()->json($comment);
    }

    public function destroy($id) {
        Comment::destroy($id);
        return response()->json(['message' => 'Comment deleted']);
    }
}
