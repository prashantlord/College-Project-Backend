<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Services\PostService;

class EditPostController extends Controller
{
    public function __construct(protected PostService $postService)
    {
    }

    public function update(PostRequest $request, $id) //  : Response
    {
        try {
            if (empty($request->validated())) {
                throw new \Exception("All the Fields are Empty");
            }

            $post = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)
                ->firstOrFail();

            $this->postService->editPost($request, $post);

            return response()->noContent();
        } catch (\Exception $exception) {
            return response()->json([
                "error" => $exception->getMessage()
            ], 400);
        }
    }
}
