<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageSection extends Model
{
    protected $fillable = [
        'key', 'title', 'subtitle', 'is_active',
        'sort_order', 'layout_variant', 'style_overrides',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'style_overrides' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('active_page_sections'));
        static::deleted(fn () => Cache::forget('active_page_sections'));
    }
}
