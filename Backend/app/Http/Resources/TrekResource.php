<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrekResource extends JsonResource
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
            'regNumber' => $this->regNumber,
            'name' => $this->name,
            'status' => $this->status,
            'totalScore' => $this->totalScore,
            'countScore' => $this->countScore,
            'average' => $this->average,
            $this->mergeWhen(
                ($this->status == 'y'),  // Condició d'inclusió
                [
                    'interestingPlaces' => InterestingPlaceResource::collection($this->whenLoaded('interestingPlaces')),
                    'meetings' => MeetingResource::collection($this->whenLoaded('meetings')),
                    'municipality' => new MunicipalityResource($this->whenLoaded('municipality')),
                ]
            )
        ];
    }
}
