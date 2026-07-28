<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SignalementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'photo_url' => $this->photo ? asset('storage/'.$this->photo) : null,
            'category' => $this->category,
            'priority' => $this->priority,
            'urgency' => $this->urgency,
            'summary' => $this->summary,
            'status' => $this->status,
            'user' => new UserResource($this->whenLoaded('user')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'incident' => new IncidentResource($this->whenLoaded('incident')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
