<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KitItem\StoreKitItemRequest;
use App\Http\Requests\KitItem\UpdateKitItemRequest;
use App\Http\Resources\KitItemResource;
use App\Models\KitItem;
use App\Services\KitItemService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class KitItemController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KitItemService $kitItemService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $items = $this->kitItemService->getPaginated();
        return KitItemResource::collection($items);
    }

    public function store(StoreKitItemRequest $request): KitItemResource
    {
        $item = $this->kitItemService->create($request->validated());
        return new KitItemResource($item);
    }

    public function show(KitItem $kitItem): KitItemResource
    {
        return new KitItemResource($kitItem);
    }

    public function update(UpdateKitItemRequest $request, KitItem $kitItem): KitItemResource
    {
        $updatedItem = $this->kitItemService->update($kitItem, $request->validated());
        return new KitItemResource($updatedItem);
    }

    public function destroy(KitItem $kitItem): Response
    {
        $this->kitItemService->delete($kitItem);
        return response()->noContent();
    }
}