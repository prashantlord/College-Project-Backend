<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategories;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CreatePostController extends Controller
{
    public function store(PostRequest $request): Response|JsonResponse
    {

        $request->validated();
        DB::beginTransaction();
        try {
            $new_post = Post::create([
                "user_id" => $request->user()->id,
                "message" => $request->message
            ]);

            if (!empty($request->hasFile('medias'))) {
                foreach ($request->file('medias') as $media) {
                    $path = Storage::disk("public")->put("/post", $media);
                    Media::create([
                        "post_id" => $new_post->id,
                        "media_path" => $path
                    ]);
                }
            }

            foreach ($request->categories as $category) {
                $new_post_category = PostCategories::create(
                    [
                        "post_id" => $new_post->id,
                        "category" => $category
                    ]
                );
            }

            DB::commit();
            return \response()->noContent();
        } catch (\Exception $exception) {
            DB::rollBack();
            return \response()->json([
                "error" => $exception->getMessage()
            ]);
        }

    }
}
