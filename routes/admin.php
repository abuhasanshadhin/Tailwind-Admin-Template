<?php

use App\Http\Controllers\Admin\AccountSettingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::view('login', 'admin.login');
        Route::post('login', [AuthController::class, 'authenticate'])->name('login');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::view('app/{any?}', 'admin.app')->where('any', '.*')->name('app');
        Route::delete('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('account_info', [AccountSettingController::class, 'accountInfo']);
        Route::post('account_info/update', [AccountSettingController::class, 'updateAccountInfo']);
        Route::put('update_password', [AccountSettingController::class, 'updatePassword']);

        Route::get('settings/{key}', [SettingController::class, 'show']);
        Route::post('settings/{key}', [SettingController::class, 'update']);

        Route::get('permissions', [PermissionController::class, 'index']);

        Route::get('roles', [RoleController::class, 'index']);
        Route::post('roles', [RoleController::class, 'store']);
        Route::put('roles/{role}', [RoleController::class, 'update']);
        Route::delete('roles/{role}', [RoleController::class, 'destroy']);

        Route::get('admins', [AdminController::class, 'index']);
        Route::post('admins', [AdminController::class, 'store']);
        Route::put('admins/{admin}', [AdminController::class, 'update']);
        Route::delete('admins/{admin}', [AdminController::class, 'destroy']);
    });
});
