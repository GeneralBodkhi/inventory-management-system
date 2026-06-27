<?php

namespace App\Services;

use App\Models\KitItem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KitItemService
{
    /**
     * Получить список деталей с пагинацией.
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return KitItem::query()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Создать деталь.
     */
    public function create(array $data): KitItem
    {
        return KitItem::create([
            'name'    => $data['name'],
            'comment' => $data['comment'] ?? null,
        ]);
    }

    /**
     * Обновить деталь.
     */
    public function update(KitItem $kitItem, array $data): KitItem
    {
        $kitItem->update(array_filter([
            'name'    => $data['name'] ?? null,
            'comment' => $data['comment'] ?? null,
        ], function ($value) {
            return $value !== null;
        }));

        return $kitItem->refresh();
    }

    /**
     * Удалить деталь.
     */
    public function delete(KitItem $kitItem): bool
    {
        return (bool) $kitItem->delete();
    }
}