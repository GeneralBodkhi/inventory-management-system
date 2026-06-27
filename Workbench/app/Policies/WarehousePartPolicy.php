<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\WarehousePart;

class WarehousePartPolicy
{
    /**
     * Суперадмину запрещено работать со складскими запасами.
     */
    public function before(User $user): ?bool
    {
        if ($user->role === UserRole::SUPERADMIN) {
            return false;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function view(User $user, WarehousePart $part): bool
    {
        return $user->branch_id === $part->branch_id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user, WarehousePart $part): bool
    {
        return $user->branch_id === $part->branch_id;
    }

    public function delete(User $user, WarehousePart $part): bool
    {
        return $user->branch_id === $part->branch_id;
    }
}