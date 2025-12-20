<?php

namespace App\Http\Controllers\Feed;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetFeedController extends Controller
{
    public function index(PostRequest $request): AnonymousResourceCollection
    {
        $query = Post::query();


        if ($request->filled('category') && $request->category !== "") {
            $query->byCategory($request->validated()['category']);
        }

        // Apply other scopes
        $query->withRelations()->inRandomOrder();

        $posts = $query->paginate(10);

        return PostResource::collection($posts);
    }
}




