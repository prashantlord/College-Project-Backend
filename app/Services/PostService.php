<?php

namespace App\Services;

use App\Models\Media;
use App\Models\PostCategories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostService
{
    /**
     * Create a new class instance.
     */

    public function handleMediaUpload(Request $request, int $post_id): void
    {
        if (!empty($request->hasFile('medias'))) {
            foreach ($request->file('medias') as $media) {
                $path = Storage::disk("public")->put("/posts", $media);
                Media::create([
                    "post_id" => $post_id,
                    "media_path" => $path
                ]);
            }
        }
    }

    public function attachCategories(array $categories, int $post_id): void
    {
        foreach ($categories as $category) {
            $new_post_category = PostCategories::create(
                [
                    "post_id" => $post_id,
                    "category" => $category
                ]
            );
        }
    }

    public function deletePost($post): void
    {
        $post->delete();
    }
}
