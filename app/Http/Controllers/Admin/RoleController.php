<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\QueryScopes\LikeQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:roles.view', ['index']),
            new Middleware('permission:roles.add', ['store']),
            new Middleware('permission:roles.edit', ['update']),
            new Middleware('permission:roles.delete', ['destroy']),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $withPermissions = $request->boolean('with_permissions');
        $withUsersCount = $request->boolean('with_users_count');

        $roles = Role::query()
            ->where('guard_name', 'admin')
            ->tap(new LikeQuery('name', $request->term))
            ->when($withPermissions, fn(Builder $query) => $query->with('permissions'))
            ->when($withUsersCount, fn(Builder $query) => $query->withCount('users'))
            ->latest()
            ->get();

        return new JsonResponse($roles);
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'admin',
        ]);

        $role->givePermissionTo($data['permissions']);

        return new JsonResponse(['message' => 'Role added sucessfully.']);
    }

    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        $data = $request->validated();

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions']);

        return new JsonResponse(['message' => 'Role updated sucessfully.']);
    }

    public function destroy(Role $role): JsonResponse
    {
        if ($role->users()->exists()) {
            return new JsonResponse([
                'message' => 'The role cannot be deleted as it is associated with existing users.',
            ], 400);
        }

        $role->delete();

        return new JsonResponse(['message' => 'Role deleted sucessfully.']);
    }
}
