<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
  
      $validatedData['user_id'] = auth()->id();
      $validatedData['title'] = strip_tags($validatedData['title']);
      $validatedData['content'] = strip_tags($validatedData['content']);
      $post = Post::create($validatedData);

        return redirect()->route('/post')->with('success', 'Post created successfully!');

    }
}
    