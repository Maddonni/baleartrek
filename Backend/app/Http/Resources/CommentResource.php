<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'comment' => $this->comment,
            'score' => $this->score,
            'status' => $this->status,
            'user_id' => $this->user_id,
            'meeting_id' => $this->meeting_id,
            $this->merge(
                [
                    'images' => ImageResource::collection($this->whenLoaded('images')),
                    'user' => new UserResource($this->whenLoaded('user')),
                ]
            )
        ];
    }
}
