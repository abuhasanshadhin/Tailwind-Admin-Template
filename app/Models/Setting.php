<?php

namespace App\Models;

use App\Casts\DynamicValueCast;
use App\Observers\SettingObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(SettingObserver::class)]
class Setting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'value' => DynamicValueCast::class,
    ];

    public static function getValue(
        string $key,
        mixed $default = null,
        string $nested_key = ''
    ): mixed {
        $value = self::where('key', $key)->value('value');

        if (filled($value)) {
            return filled($nested_key)
                ? data_get($value, $nested_key, $default)
                : $value;
        }
        return value($default);
    }

    public static function setValue(string $key, mixed $value): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
