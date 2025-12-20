<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Services\PostService;
use Illuminate\Support\Facades\DB;

class EditPostController extends Controller
{
    public function __construct(protected PostService $postService)
    {
    }

    public function update(PostRequest $request, $id) //  : Response
    {
        try {
            DB::beginTransaction();
            $validated = $request->validated();

            if (empty($validated)) {
                throw new \Exception("All the Fields are Empty");
            }

            $post = $request->user()->posts()->where("id", $id)->firstOrFail();

            if (!empty($validated['message'])) {
                $post->update(["message" => $validated['message']]);
            }

            if (isset($validated['categories'])) {
                $post->categories()->delete();
                $this->postService->attachCategories($validated['categories'], $post->id);
            }

            if (isset($validated['medias'])) {
                $post->medias()->delete();
                $this->postService->handleMediaUpload($request, $post->id);
            }

            DB::commit();
            return response()->noContent();
        } catch (\Throwable $exception) {
            DB::rollBack();
            return response()->json([
                "error" => $exception->getMessage()
            ], 400);
        }
    }
}
