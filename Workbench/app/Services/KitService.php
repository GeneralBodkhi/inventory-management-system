<?php

namespace App\Services;

use App\Models\Kit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class KitService
{
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Kit::query()
            ->where('branch_id', Auth::user()->branch_id)
            ->with(['branch']) 
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Kit
    {
        return DB::transaction(function () use ($data) {
            $data['branch_id'] = Auth::user()->branch_id;
            
            /** @var Kit $kit */
            $kit = Kit::create([
                'number'    => $data['number'],
                'branch_id' => $data['branch_id'],
            ]);

            if (!empty($data['items'])) {
                $this->syncItems($kit, $data['items']);
            }

            return $kit;
        });
    }

    public function update(Kit $kit, array $data): Kit
    {
        return DB::transaction(function () use ($kit, $data) {
            $kit->update(array_filter([
                'number'    => $data['number'] ?? null,
                'branch_id' => $data['branch_id'] ?? null,
            ]));

            if (isset($data['items'])) {
                $this->syncItems($kit, $data['items']);
            }

            return $kit->load(['branch', 'items']);
        });
    }

    public function delete(Kit $kit): bool
    {
        return (bool) $kit->delete();
    }

    private function syncItems(Kit $kit, array $items): void
    {
        $syncData = [];
        foreach ($items as $item) {
            $syncData[$item['id']] = ['count' => $item['quantity'] ?? 1];
        }
        
        $kit->items()->sync($syncData);
    }
}