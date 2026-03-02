<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Http\Resources\PostResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request): PostResource
    {
        $validated = $request->validated();

        Comment::query()->create([
            'post_id' => $validated['post_id'],
            'user_id' => Auth::id(),
            'message' => $validated['message'],
        ]);
        $post = Post::query()->find($validated['post_id']);

        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentRequest $request, Comment $comment): PostResource
    {
        $validated = $request->validated();

        abort_if($comment->user_id !== Auth::id(), 403);

        $comment->update([
            'message' => $validated['message'],
        ]);

        $post = Post::query()->find($validated['post_id']);

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        abort_if($comment->user_id !== Auth::id(), 403);

        $comment->delete();

        return response()->noContent();
    }
}
