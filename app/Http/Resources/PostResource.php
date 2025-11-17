<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'content'   => $this->content,
            'excerpt'   => substr($this->content, 0, 150) . '...',

            'author'    => new UserResource($this->whenLoaded('user')),

            'category'  => new CategoryResource($this->whenLoaded('category')),

            'comments_count' => $this->whenLoaded('comments', function () {
                return $this->comments->count();
            }),

            'created_at' => $this->created_at?->format('Y-m-d H:i'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i'),
        ];
    }

}
