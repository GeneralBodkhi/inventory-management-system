<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PartType\StorePartTypeRequest;
use App\Http\Requests\PartType\UpdatePartTypeRequest;
use App\Http\Resources\PartTypeResource;
use App\Models\PartType;
use App\Services\PartTypeService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PartTypeController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected PartTypeService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', PartType::class);

        return PartTypeResource::collection($this->service->getPaginated());
    }

    public function store(StorePartTypeRequest $request): PartTypeResource
    {
        $this->authorize('create', PartType::class);

        return new PartTypeResource($this->service->create($request->validated()));
    }

    public function show(PartType $partType): PartTypeResource
    {
        $this->authorize('view', $partType);

        return new PartTypeResource($partType);
    }

    public function update(UpdatePartTypeRequest $request, PartType $partType): PartTypeResource
    {
        $this->authorize('update', $partType);

        return new PartTypeResource($this->service->update($partType, $request->validated()));
    }

    public function destroy(PartType $partType): Response
    {
        $this->authorize('delete', $partType);

        $this->service->delete($partType);
        
        return response()->noContent();
    }
}