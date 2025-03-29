<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function show($key): JsonResponse
    {
        $setting = Setting::getValue($key);

        return new JsonResponse($setting);
    }

    public function update(SettingRequest $request, $key): JsonResponse
    {
        switch ($key) {
            default:
                Setting::setValue($key, $request->validated());
                break;
        }

        return new JsonResponse([
            'message' => sprintf(
                '%s updated successfully.',
                Str::of($key)->headline()->apa()
            ),
        ]);
    }
}
