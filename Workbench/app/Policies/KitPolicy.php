<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Kit;
use App\Models\User;

class KitPolicy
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

    public function view(User $user, Kit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user, Kit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }

    public function delete(User $user, Kit $kit): bool
    {
        return $user->branch_id === $kit->branch_id;
    }
}