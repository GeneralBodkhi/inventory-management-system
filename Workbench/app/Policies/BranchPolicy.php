<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{

    public function before(User $user): ?bool
    {
        if ($user->role === UserRole::SUPERADMIN) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function view(User $user, Branch $branch): bool
    {
        return $user->branch_id === $branch->id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Branch $branch): bool
    {
        return $user->branch_id === $branch->id;
    }

    public function delete(User $user, Branch $branch): bool
    {
        return false;
    }
}