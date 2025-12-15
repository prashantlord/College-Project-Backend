<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostService
{
    /**
     * Create a new class instance.
     */

    public function handleMediaUpload(Request $request, int $id): void
    {
        if (!empty($request->hasFile('media'))) {
            foreach ($request->file('media') as $media) {
                $path = Storage::disk("public")->put("/posts", $media);
                Media::create([
                    "post_id" => $id,
                    "media_path" => $path
                ]);
            }
        }
    }

    public function attachCategories(array $categories, $id): void
    {
        foreach ($categories as $category) {
            $new_post_category = PostCategories::create(
                [
                    "post_id" => $id,
                    "category" => $category
                ]
            );
        }
    }

    public function createPost(Request $request): void
    {
        $new_post = Post::create([
            "user_id" => $request->user()->id,
            "message" => $request->message
        ]);

        $this->handleMediaUpload($request, $new_post->id);
        $this->attachCategories($request->categories, $new_post->id);
    }

    public function editPost(Request $request, $post)
    {

    }

}
