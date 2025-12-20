<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CreatePostController extends Controller
{

    public function __construct(protected PostService $postService)
    {
    }

    public function store(PostRequest $request): Response|JsonResponse
    {

        DB::beginTransaction();
        try {
            $new_post = Post::create([
                "user_id" => $request->user()->id,
                "message" => $request->message
            ]);

            $this->postService->handleMediaUpload($request, $new_post->id);
            $this->postService->attachCategories($request->validated()['categories'], $new_post->id);

            DB::commit();
            return \response()->noContent();
        } catch (\Exception $exception) {
            DB::rollBack();
            return \response()->json([
                "error" => $exception->getMessage()
            ], 400);
        }

    }
}
