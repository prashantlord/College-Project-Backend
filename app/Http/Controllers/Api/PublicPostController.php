<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = Post::when($request->has('search'), function ($query) use ($request): void {
            $searchTerm = $request->input('search');

            $query->where(function ($query) use ($searchTerm): void {
                $query->whereHas('user', function ($query) use ($searchTerm): void {
                    $query->where('name', 'like', '%'.$searchTerm.'%');
                })
                    ->orWhere('category', 'like', '%'.$searchTerm.'%');
            });
        })->orderBy('like_count', 'desc')->paginate(10);

        return PostResource::collection($posts);
    }

    /**
     * Return only single post.
     */
    public function show(Request $request, Post $post): PostResource
    {
        return new PostResource($post);
    }
}
