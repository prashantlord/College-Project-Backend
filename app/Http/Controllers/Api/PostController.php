<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InteractionRequest;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\ImageUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct(private readonly ImageUpload $imageUpload) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_post = Auth::user()->posts;

        return PostResource::collection($user_post);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request): \App\Http\Resources\PostResource
    {
        $validated = $request->validated();

        if ($request->hasFile('post_image')) {
            $validated['post_image'] = $this->imageUpload->upload('post_image', $request->file('post_image'));
        }

        $post = Post::query()->create(array_merge(
            ['user_id' => Auth::id()],
            $validated
        ));

        return new PostResource($post);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): \App\Http\Resources\PostResource
    {
        $post = Post::query()->findOrFail($id);

        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, string $id): \App\Http\Resources\PostResource
    {
        $user = Auth::user();

        $post = $user->posts()->findOrFail($id);

        $validated = $request->validated();

        if ($request->hasFile('post_image')) {
            if ($post->post_image && Storage::disk('public')->exists($post->post_image)) {
                Storage::disk('public')->delete($post->post_image);
            }

            $validated['post_image'] = config('app.url').'/storage/'.$request->file('post_image')->store('post_images', 'public');  // ✅ fixed typo here too
        }

        $post->update(array_merge(['user_id' => Auth::id()], $validated));

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $post = $user->posts()->findOrFail($id);

        if ($post->post_image && Storage::disk('public')->exists($post->post_image)) {
            Storage::disk('public')->delete($post->post_image);
        }

        $post->delete();

        return response()->noContent();
    }

    /**
     * Handle post interaction (like/unlike).
     *
     * @throws \Throwable
     */
    public function interaction(InteractionRequest $request, string $postId): PostResource
    {
        $post = Post::findOrFail($postId);
        $userId = $request->user()->id;

        DB::transaction(function () use ($post, $userId): void {
            $deleted = $post->postInteractions()
                ->where('user_id', $userId)
                ->delete();

            if ($deleted) {
                // Unlike
                $post->decrement('like_count');
            } else {
                // Like - use firstOrCreate to handle race conditions
                $post->postInteractions()->firstOrCreate([
                    'post_id' => $post->id,
                    'user_id' => $userId,
                ]);
                $post->increment('like_count');
            }
        });

        return new PostResource($post->fresh());
    }
}
