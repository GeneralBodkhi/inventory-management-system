<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'number'    => $this->number,
            'branch_id' => $this->branch_id,
            
            'branch' => new BranchResource($this->whenLoaded('branch')),
            
            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id'         => $item->id,
                        'name'       => $item->name ?? null,
                        'quantity'   => $item->pivot?->count ?? 1,
                        'pivot'      => [
                            'count' => $item->pivot?->count ?? 1
                        ]
                    ];
                });
            }),
            
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}