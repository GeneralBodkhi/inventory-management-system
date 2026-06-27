<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\WarehousePart
 */
class WarehousePartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'count' => $this->count,
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'part_type' => new PartTypeResource($this->whenLoaded('partType')),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}