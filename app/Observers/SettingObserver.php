<?php

namespace App\Observers;

use App\Models\Setting;
use Illuminate\Support\Arr;

class SettingObserver
{
    /**
     * Handle the Setting "created" event.
     */
    public function created(Setting $setting): void
    {
        $this->clearCache($setting);
    }

    /**
     * Handle the Setting "updated" event.
     */
    public function updated(Setting $setting): void
    {
        $this->clearCache($setting);
    }

    public function clearCache(Setting $setting): void
    {
        $cacheKeys = [
            'common' => [],
        ];

        if ($setting->wasChanged('value')) {
            $keys = Arr::get($cacheKeys, $setting->key, []);
            clear_cache($keys);
        }
    }
}
