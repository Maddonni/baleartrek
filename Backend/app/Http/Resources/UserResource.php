<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'lastname' => $this->lastname,
            'dni' => $this->dni,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'phone' => $this->phone,
            'password' => $this->password,
            $this->merge(
                [
                    'role' => new RoleResource($this->whenLoaded('role')),
                    'meeting' => new MeetingResource($this->whenLoaded('meeting')),
                    'meetings' => MeetingResource::collection($this->whenLoaded('meetings')),
                    'comments' => CommentResource::collection($this->whenLoaded('comments')),
                ]
            )
        ];
    }
}
