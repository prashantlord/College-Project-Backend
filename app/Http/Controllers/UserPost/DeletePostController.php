<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeletePostController extends Controller
{
    public function destroy(Request $request, $id): Response
    {
//        $posts = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)
//            ->firstOrFail()->delete();

        $post = Post::forUserPost($request->user()->id, $id)->firstOrFail()->delete();

        return \response()->noContent();
    }
}
