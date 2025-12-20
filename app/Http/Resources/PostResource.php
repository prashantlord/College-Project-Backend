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
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "message" => $this->message,
            "medias" => MediaResource::collection($this->whenLoaded("medias")),
            "interactions" => InteractionResource::collection($this->whenLoaded("interactions")),
            "categories" => CategoryResource::collection($this->whenLoaded("categories")),
            "created_at" => $this->created_at->format('Y M d')
        ];
    }
}
