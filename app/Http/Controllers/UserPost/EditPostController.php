<?php

namespace App\Http\Controllers\UserPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use Illuminate\Http\Response;

class EditPostController extends Controller
{
    public function update(PostRequest $request, $id): Response
    {
        $request->validated();

        $post = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)
            ->firstOrFail();
        if (!empty($request->message)) {
            $post = $request->message;
        }

        return response()->noContent();
    }
}
