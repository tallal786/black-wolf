<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }

    public static function stored(): array
    {
        return Cache::rememberForever('site_settings', fn () => static::pluck('value', 'key')->all());
    }

    public static function get(string $key): ?string
    {
        $v = static::stored()[$key] ?? null;
        return ($v !== null && $v !== '') ? $v : config("site.settings.$key.default");
    }
}
