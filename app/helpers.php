<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

if (! function_exists('countries')) {

    function countries(): Collection
    {
        $filename = public_path('data/countries.json');
        $json = file_get_contents($filename);
        $countries = json_decode($json);
        return collect($countries);
    }
}

if (! function_exists('push_non_empty')) {

    function push_non_empty(array &$array, $value): void
    {
        if (filled($value)) {
            $array[] = $value;
        }
    }
}

if (! function_exists('admin_can')) {

    function adminCan($permission): void
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();

        abort_unless(
            $admin->hasRole('Super Admin') || $admin->hasPermissionTo($permission, 'admin'),
            message: 'You are not authorized to perform this action.',
            code: 403,
        );
    }
}

if (! function_exists('file_url')) {

    function file_url(?string $path): ?string
    {
        return filled($path) ? url(Storage::url($path)) : null;
    }
}

if (! function_exists('trim_zero')) {

    function trim_zero(float|string $number): string
    {
        return strpos((string) $number, '.') !== false
            ? rtrim(rtrim((string) $number, '0'), '.')
            : (string) $number;
    }
}

if (! function_exists('cache_remember')) {

    function cache_remember(
        string $key,
        Closure $callback,
        Closure|DateTimeInterface|DateInterval|int|null $ttl = null
    ) {
        if (config('cache.enabled')) {
            return is_null($ttl)
                ? Cache::rememberForever($key, $callback)
                : Cache::remember($key, $ttl, $callback);
        }
        return $callback();
    }
}

if (! function_exists('clear_cache')) {

    function clear_cache(array|string $key): void
    {
        foreach (Arr::wrap($key) as $value) {
            Cache::forget($value);
        }
    }
}
