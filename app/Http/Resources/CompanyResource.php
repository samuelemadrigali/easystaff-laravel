<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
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
            'logo' => new MediaResource($this->logo),
            'code' => $this->code,
            'priority' => $this->priority,
            'isVisible' => $this->is_visible,
            'boats' => BoatResource::collection($this->whenLoaded('boats')),
            'destinations' => DestinationResource::collection($this->whenLoaded('destinations')),
        ];
    }
}
