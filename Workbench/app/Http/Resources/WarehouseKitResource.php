<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseKitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'count' => $this->count,
            
            'branch_id' => $this->branch_id,
            'kit_id' => $this->kit_id,

            'branch' => new BranchResource($this->whenLoaded('branch')),
            'kit' => new KitResource($this->whenLoaded('kit')),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}