<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostDetailsResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'      => $this->id,
            'title'   => $this->title,
            'content' => $this->content,

            'author'  => new UserResource($this->whenLoaded('user')),
            'category'=> new CategoryResource($this->whenLoaded('category')),

            'comments' => CommentResource::collection(
                $this->whenLoaded('comments')
            ),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
