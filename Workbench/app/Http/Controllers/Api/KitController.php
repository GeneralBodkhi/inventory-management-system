<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KitResource;
use App\Models\Kit;
use App\Services\KitService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class KitController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KitService $kitService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Kit::class);

        $kits = $this->kitService->getPaginated();

        $kits->load(['branch', 'items']);
        
        return KitResource::collection($kits);
    }

    public function store(Request $request): KitResource
    {
        $this->authorize('create', Kit::class);

        $validated = $request->validate([
            'number' => [
                'required',
                'string',
                'max:255',
                'unique:kits,number,NULL,id,branch_id,' . $request->user()?->branch_id,
            ],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.id'       => ['required', 'integer', 'exists:kit_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $kit = $this->kitService->create($validated);
        
        return new KitResource($kit->load(['branch', 'items']));
    }

    public function show(Kit $kit): KitResource
    {
        $this->authorize('view', $kit);

        return new KitResource($kit->load(['branch', 'items']));
    }

    public function update(Request $request, Kit $kit): KitResource
    {
        $this->authorize('update', $kit);

        $validated = $request->validate([
            'number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'unique:kits,number,' . $kit->id . ',id,branch_id,' . $request->user()?->branch_id,
            ],
            'items'            => ['sometimes', 'required', 'array', 'min:1'],
            'items.*.id'       => ['required_with:items', 'integer', 'exists:kit_items,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
        ]);

        $updatedKit = $this->kitService->update($kit, $validated);
        
        return new KitResource($updatedKit->load(['branch', 'items']));
    }

    /**
     * Удалить комплект.
     */
    public function destroy(Kit $kit): Response
    {
        $this->authorize('delete', $kit);

        $this->kitService->delete($kit);
        
        return response()->noContent();
    }
}