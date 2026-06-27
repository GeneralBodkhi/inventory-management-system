<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WarehouseKit;
use App\Enums\UserRole;

class WarehouseKitPolicy
{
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

    public function view(User $user, WarehouseKit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user, WarehouseKit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }

    public function delete(User $user, WarehouseKit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }
}