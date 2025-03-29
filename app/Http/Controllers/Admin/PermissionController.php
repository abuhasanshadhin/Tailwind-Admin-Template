<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:roles.view', ['index']),
        ];
    }

    public function index(): JsonResponse
    {
        $permissions = Permission::query()
            ->where('guard_name', 'admin')
            ->get();

        return new JsonResponse($permissions);
    }
}
