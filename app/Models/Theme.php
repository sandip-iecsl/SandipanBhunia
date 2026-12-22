<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Theme extends Model
{
    protected $fillable = [
        'name', 'slug', 'light_tokens', 'dark_tokens', 'shared_tokens',
        'module_styles', 'is_active',
    ];

    protected $casts = [
        'light_tokens' => 'array',
        'dark_tokens' => 'array',
        'shared_tokens' => 'array',
        'module_styles' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('active_theme'));
        static::deleted(fn () => Cache::forget('active_theme'));
    }
}
