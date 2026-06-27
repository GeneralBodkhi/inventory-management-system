<?php

namespace App\Services;

use App\Models\Branch;
use App\Enums\UserRole;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class BranchService
{

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        $user = Auth::user();
        $query = Branch::query();

        if ($user->role !== UserRole::SUPERADMIN) {
            $query->where('id', $user->branch_id);
        }

        return $query->paginate($perPage);
    }

    public function create(array $data): Branch
    {
        return Branch::create($data);
    }

    public function update(Branch $branch, array $data): Branch
    {
        $branch->update($data);
        return $branch->refresh();
    }

    public function delete(Branch $branch): void
    {
        $branch->delete();
    }
}