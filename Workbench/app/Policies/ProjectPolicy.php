<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Суперадмину запрещено работать с проектами.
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

    public function view(User $user, Project $project): bool
    {
        return $user->branch_id === $project->branch_id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->branch_id === $project->branch_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->branch_id === $project->branch_id;
    }
}