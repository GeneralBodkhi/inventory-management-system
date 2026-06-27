<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\StoreWarehouseKitRequest;
use App\Http\Resources\WarehouseKitResource;
use App\Models\WarehouseKit;
use App\Services\WarehouseKitService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class WarehouseKitController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected WarehouseKitService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', WarehouseKit::class);

        return WarehouseKitResource::collection($this->service->getPaginated());
    }

    public function store(StoreWarehouseKitRequest $request): WarehouseKitResource
    {
        $this->authorize('create', WarehouseKit::class);

        $kit = $this->service->storeOrUpdate($request->validated());

        return new WarehouseKitResource($kit->load(['branch', 'kit']));
    }

    public function show(WarehouseKit $warehouseKit): WarehouseKitResource
    {
        $this->authorize('view', $warehouseKit);

        return new WarehouseKitResource($warehouseKit->load(['branch', 'kit']));
    }

    public function update(StoreWarehouseKitRequest $request, WarehouseKit $warehouseKit): WarehouseKitResource
    {
        $this->authorize('update', $warehouseKit);

        $warehouseKit->update($request->validated());

        return new WarehouseKitResource($warehouseKit->load(['branch', 'kit']));
    }

    public function destroy(WarehouseKit $warehouseKit): Response
    {
        $this->authorize('delete', $warehouseKit);

        $this->service->delete($warehouseKit);

        return response()->noContent();
    }
}