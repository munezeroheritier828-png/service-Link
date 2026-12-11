<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Get all posts (newest first)
    public function index()
    {
        return Post::latest()->get();
    }

    // Save a new post
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        return Post::create($data);
    }

    // Change an old post
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $post->update($data);

        return $post;
    }

    // Remove a post
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->noContent();
    }
}