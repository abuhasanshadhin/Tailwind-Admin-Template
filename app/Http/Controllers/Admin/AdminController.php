<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\QueryScopes\LikeQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Arr;

class AdminController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:admins.view', ['index']),
            new Middleware('permission:admins.add', ['store']),
            new Middleware('permission:admins.edit', ['update']),
            new Middleware('permission:admins.delete', ['destroy']),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $admins = Admin::query()
            ->with('roles')
            ->tap(new LikeQuery(['first_name', 'last_name', 'email'], $request->term))
            ->latest()
            ->get();

        return new JsonResponse($admins);
    }

    public function store(AdminRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        $admin = Admin::create(Arr::except($data, 'roles'));
        $admin->roles()->attach($data['roles']);

        return new JsonResponse(['message' => 'Admin added sucessfully.']);
    }

    public function update(AdminRequest $request, Admin $admin): JsonResponse
    {
        $data = $request->validated();

        if (Arr::has($data, 'password')) {
            if (filled($data['password'])) {
                $data['password'] = bcrypt($data['password']);
            } else {
                unset($data['password']);
            }
        }

        $admin->update(Arr::except($data, 'roles'));
        $admin->roles()->sync($data['roles']);

        return new JsonResponse(['message' => 'Admin updated sucessfully.']);
    }

    public function destroy(Admin $admin): JsonResponse
    {
        $admin->delete();

        return new JsonResponse(['message' => 'Admin deleted sucessfully.']);
    }
}
