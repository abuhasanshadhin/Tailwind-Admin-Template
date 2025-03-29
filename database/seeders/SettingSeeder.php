<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = self::getSettings();

        foreach ($settings as $key => $setting) {
            Setting::setValue($key, $setting['value']);
        }
    }

    public static function getSettings(?string $key = null): mixed
    {
        $settings = [
            'common' => [
                'value' => [],
                'validation' => [
                    'rules' => [],
                ],
            ],
        ];

        return filled($key) ? Arr::get($settings, $key) : $settings;
    }
}
