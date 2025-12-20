<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class GetPostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
//        $posts = $request->user()->posts()->with(["medias", "interactions", "categories"])->latest("created_at")->get();
        $posts = Post::forAllPost($request->user())->get();
        return PostResource::collection($posts);
    }

    public function show(Request $request, $id)
    {
//        $post = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)->first();

        $post = Post::forSinglePost($id)->first();
        return new PostResource($post);
    }
}
