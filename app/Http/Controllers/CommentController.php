<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment.
     */
    public function store(Request $request, $id)
    {
        // validate comment
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // get post
        $post = Post::findOrFail($id);

        // create comment
        Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'post_id' => $post->id,
        ]);

        // redirect back
        return redirect()->route('posts.show', $post->id)
                         ->with('success', 'Comment added successfully!');
    }
}
