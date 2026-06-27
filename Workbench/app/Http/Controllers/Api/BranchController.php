<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Branch\StoreBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Http\Resources\BranchResource;
use App\Models\Branch;
use App\Services\BranchService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BranchController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected BranchService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Branch::class);

        return BranchResource::collection($this->service->getPaginated());
    }

    public function store(StoreBranchRequest $request): BranchResource
    {
        $this->authorize('create', Branch::class);

        return new BranchResource($this->service->create($request->validated()));
    }

    public function show(Branch $branch): BranchResource
    {
        $this->authorize('view', $branch);

        return new BranchResource($branch);
    }

    public function update(UpdateBranchRequest $request, Branch $branch): BranchResource
    {
        $this->authorize('update', $branch);

        return new BranchResource($this->service->update($branch, $request->validated()));
    }

    public function destroy(Branch $branch): Response
    {
        $this->authorize('delete', $branch);

        $this->service->delete($branch);
        
        return response()->noContent();
    }
}