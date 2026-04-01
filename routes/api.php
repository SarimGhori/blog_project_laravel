<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

// 🔹 GET all posts
Route::get('/posts', function () {
    return Post::all();
});

// 🔹 CREATE post
Route::post('/posts', function (Request $request) {

    $user = DB::table('users')->first();

    $post = Post::create([
        'user_id' => $user->id,
        'title' => $request->title,
        'content' => $request->content
    ]);

    return response()->json($post);
});

// 🔹 UPDATE post
Route::put('/posts/{id}', function (Request $request, $id) {

    $post = Post::find($id);

    if (!$post) {
        return response()->json(['error' => 'Post not found'], 404);
    }

    $post->update([
        'title' => $request->title,
        'content' => $request->content
    ]);

    return response()->json($post);
});

// 🔹 DELETE post
Route::delete('/posts/{id}', function ($id) {

    $post = Post::find($id);

    if (!$post) {
        return response()->json(['error' => 'Post not found'], 404);
    }

    $post->delete();

    return response()->json(['message' => 'Post deleted']);
});