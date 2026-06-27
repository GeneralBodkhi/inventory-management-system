<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->role === UserRole::SUPERADMIN) {
            return true;
        }
        
        return false;
    }

    public function viewAny(User $user): bool { return false; }
    public function view(User $user, User $model): bool { return false; }
    public function create(User $user): bool { return false; }
    public function update(User $user, User $model): bool { return false; }
    public function delete(User $user, User $model): bool { return false; }
}