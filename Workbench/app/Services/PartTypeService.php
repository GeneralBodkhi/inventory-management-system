<?php

namespace App\Services;

use App\Models\PartType;
use Illuminate\Pagination\LengthAwarePaginator;

class PartTypeService
{
    /**
     * Глобальный список типов деталей для всех админов.
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return PartType::query()
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): PartType
    {
        return PartType::create($data);
    }

    public function update(PartType $partType, array $data): PartType
    {
        $partType->update($data);
        return $partType->refresh();
    }

    public function delete(PartType $partType): void
    {
        $partType->delete();
    }
}