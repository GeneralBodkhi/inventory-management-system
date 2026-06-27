<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected UserService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);

        return UserResource::collection($this->service->getPaginated());
    }

    public function store(StoreUserRequest $request): UserResource
    {
        $this->authorize('create', User::class);

        $user = $this->service->create($request->validated());
        
        return new UserResource($user->load('branch'));
    }

    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user->load('branch'));
    }

    public function update(StoreUserRequest $request, User $user): UserResource
    {
        $this->authorize('update', $user);

        $updated = $this->service->update($user, $request->validated());
        
        return new UserResource($updated->load('branch'));
    }

    public function destroy(User $user): Response
    {
        $this->authorize('delete', $user);

        $this->service->delete($user);
        
        return response()->noContent();
    }
}