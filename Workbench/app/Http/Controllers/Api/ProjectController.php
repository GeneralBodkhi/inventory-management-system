<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ProjectService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Project::class);

        return ProjectResource::collection($this->service->getPaginated());
    }

    public function store(StoreProjectRequest $request): ProjectResource
    {
        $this->authorize('create', Project::class);

        $project = $this->service->create($request->validated());
        
        return new ProjectResource($project->load('branch'));
    }

    public function show(Project $project): ProjectResource
    {
        $this->authorize('view', $project);

        return new ProjectResource($project->load(['branch', 'partTypes']));
    }

    public function update(StoreProjectRequest $request, Project $project): ProjectResource
    {
        $this->authorize('update', $project);

        $updated = $this->service->update($project, $request->validated());
        
        return new ProjectResource($updated->load(['branch', 'partTypes']));
    }

    public function destroy(Project $project): Response
    {
        $this->authorize('delete', $project);

        $this->service->delete($project);
        
        return response()->noContent();
    }
}