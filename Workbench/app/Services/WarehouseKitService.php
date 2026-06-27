<?php

namespace App\Services;

use App\Models\WarehouseKit;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class WarehouseKitService
{
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return WarehouseKit::query()
            ->where('branch_id', Auth::user()->branch_id)
            ->with(['branch', 'kit'])
            ->latest()
            ->paginate($perPage);
    }

    public function storeOrUpdate(array $data): WarehouseKit
    {
        $branchId = Auth::user()->branch_id;

        $kit = WarehouseKit::where('branch_id', $branchId)
            ->where('kit_id', $data['kit_id'])
            ->first();

        if ($kit) {
            $kit->increment('count', $data['count']);
            return $kit->refresh();
        }

        return WarehouseKit::create([
            'branch_id' => $branchId,
            'kit_id' => $data['kit_id'],
            'count' => $data['count'],
        ]);
    }

    public function delete(WarehouseKit $kit): void
    {
        $kit->delete();
    }
}