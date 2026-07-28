<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'signalements_count' => $this->whenLoaded('signalements') ? $this->signalements->count() : null,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
