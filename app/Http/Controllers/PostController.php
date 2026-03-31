<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    // Show all posts
    public function index()
    {
        $posts = Post::all();
        return view('posts', compact('posts'));
    }

    // Show create form
    public function create()
    {
        return view('create');
    }

    // Store new post
    public function store(Request $request)
    {
        // Latest user ka ID le lo
        $user = DB::table('users')->latest()->first();

        Post::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect('/posts');
    }

    // Show edit form
    public function edit($id)
    {
        $post = Post::find($id);
        return view('edit', compact('post'));
    }

    // Update post
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        $post->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect('/posts');
    }

    // Delete post
    public function destroy($id)
    {
        $post = Post::find($id);

        if ($post) {
            $post->delete();
        }

        return redirect('/posts');
    }
}