<?php

namespace App\Services;

use App\Models\WarehousePart;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class WarehousePartService
{
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return WarehousePart::query()
            ->where('branch_id', Auth::user()->branch_id)
            ->with(['branch', 'partType'])
            ->latest()
            ->paginate($perPage);
    }

    public function storeOrUpdate(array $data): WarehousePart
    {
        $branchId = Auth::user()->branch_id;

        $part = WarehousePart::where('branch_id', $branchId)
            ->where('part_type_id', $data['part_type_id'])
            ->first();

        if ($part) {
            $part->increment('count', $data['count']);
            return $part->refresh();
        }

        return WarehousePart::create([
            'branch_id' => $branchId,
            'part_type_id' => $data['part_type_id'],
            'count' => $data['count'],
        ]);
    }

    public function delete(WarehousePart $part): void
    {
        $part->delete();
    }
}