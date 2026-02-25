<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    #[\Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'user' => new UserResource($this->resource->user),
            'message' => $this->resource->message,
            'category' => $this->resource->category,
            'post_image' => $this->resource->post_image,
            'like_count' => $this->resource->like_count,
            'liked_user' => UserPostResource::collection($this->resource->postInteractions),
            'comments' => CommentResource::collection($this->resource->comments),
            'created_at' => $this->resource->created_at->format('Y M d'),
        ];
    }
}
