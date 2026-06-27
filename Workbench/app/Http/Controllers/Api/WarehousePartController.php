<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\StoreWarehousePartRequest;
use App\Http\Resources\WarehousePartResource;
use App\Models\WarehousePart;
use App\Services\WarehousePartService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class WarehousePartController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected WarehousePartService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', WarehousePart::class);

        return WarehousePartResource::collection($this->service->getPaginated());
    }

    public function store(StoreWarehousePartRequest $request): WarehousePartResource
    {
        $this->authorize('create', WarehousePart::class);

        $part = $this->service->storeOrUpdate($request->validated());
        
        return new WarehousePartResource($part->load(['branch', 'partType']));
    }

    public function show(WarehousePart $warehousePart): WarehousePartResource
    {
        $this->authorize('view', $warehousePart);

        return new WarehousePartResource($warehousePart->load(['branch', 'partType']));
    }

    public function update(StoreWarehousePartRequest $request, WarehousePart $warehousePart): WarehousePartResource
    {
        $this->authorize('update', $warehousePart);

        $warehousePart->update($request->validated());
        
        return new WarehousePartResource($warehousePart->load(['branch', 'partType']));
    }

    public function destroy(WarehousePart $warehousePart): Response
    {
        $this->authorize('delete', $warehousePart);

        $this->service->delete($warehousePart);
        
        return response()->noContent();
    }
}