<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class GetPostController extends Controller
{

    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = $request->user()->posts()->with(["medias", "interactions", "categories"])->latest("created_at")->get();
        return PostResource::collection($posts);
    }

    public function show(Request $request, $id){
        $posts = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)
            ->first();
        return new PostResource($posts);
    }
}
