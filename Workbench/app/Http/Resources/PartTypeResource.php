<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PartType
 */
class PartTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'comment' => $this->comment,
            'count' => $this->pivot?->count ?? 1,
            'is_available' => (bool) ($this->pivot?->is_available ?? false),
            
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}