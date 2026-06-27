<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Project::query()
            ->where('branch_id', Auth::user()->branch_id)
            ->with(['branch', 'partTypes'])
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Project
    {
        return DB::transaction(function () use ($data) {
            $data['branch_id'] = Auth::user()->branch_id;

            /** @var Project $project */
            $project = Project::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'difficulty_level' => $data['difficulty_level'],
                'branch_id' => $data['branch_id'],
            ]);

            if (!empty($data['parts'])) {
                $this->syncParts($project, $data['parts']);
            }

            return $project;
        });
    }

    public function update(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $project->update(array_filter([
                'name' => $data['name'] ?? null,
                'description' => $data['description'] ?? null,
                'difficulty_level' => $data['difficulty_level'] ?? null,
            ]));

            if (isset($data['parts'])) {
                $this->syncParts($project, $data['parts']);
            }

            return $project->refresh();
        });
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }

    protected function syncParts(Project $project, array $parts): void
    {
        $syncData = [];
        foreach ($parts as $part) {
            $syncData[$part['id']] = [
                'count' => $part['count'],
                'is_available' => $part['is_available'] ?? true
            ];
        }
        $project->partTypes()->sync($syncData);
    }
}