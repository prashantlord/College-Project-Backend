<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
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
            $this->postService->createPost($request);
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
