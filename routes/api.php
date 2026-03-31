<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

Route::get('/posts', function () {
    return Post::all();
});

Route::post('/posts', function (Request $request) {

    $user = DB::table('users')->first();

    $post = Post::create([
        'user_id' => $user->id,
        'title' => $request->title,
        'content' => $request->content
    ]);

    return response()->json($post);
});