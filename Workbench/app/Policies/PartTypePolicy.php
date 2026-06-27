<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\PartType;
use App\Models\User;

class PartTypePolicy
{
    /**
     * Суперадмину закрыт доступ к справочнику деталей.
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

    public function view(User $user, PartType $partType): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user, PartType $partType): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function delete(User $user, PartType $partType): bool
    {
        return $user->role === UserRole::ADMIN;
    }
}