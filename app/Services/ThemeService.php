<?php

namespace App\Services;

use App\Models\Theme;
use App\Models\PageSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ThemeService
{
    public function active(): ?Theme
    {
        return Cache::rememberForever('active_theme', function () {
            return Theme::where('is_active', true)->latest('updated_at')->first()
                ?? Theme::where('slug', 'obsidian-glass')->first();
        });
    }

    public function sections(): Collection
    {
        return Cache::rememberForever('active_page_sections', function () {
            $sections = PageSection::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            return $sections->isNotEmpty() ? $sections : $this->defaultSections();
        });
    }

    public function cssVariables(): array
    {
        $theme = $this->active();
        $light = $theme?->light_tokens ?? $this->defaultLightTokens();
        $dark = $theme?->dark_tokens ?? $this->defaultDarkTokens();
        $shared = $theme?->shared_tokens ?? [];

        return [
            'light' => array_merge($this->defaultLightTokens(), $shared, $light),
            'dark' => array_merge($this->defaultDarkTokens(), $shared, $dark),
        ];
    }

    public function flush(): void
    {
        Cache::forget('active_theme');
        Cache::forget('active_page_sections');
    }

    public function defaultLightTokens(): array
    {
        return [
            '--bg-primary' => '#f7f8fc',
            '--bg-secondary' => '#eef1f8',
            '--surface-card' => 'rgba(255,255,255,.78)',
            '--text-primary' => '#111827',
            '--text-secondary' => '#475569',
            '--text-muted' => '#64748b',
            '--accent-primary' => '#6366f1',
            '--accent-secondary' => '#ec4899',
            '--border-color' => 'rgba(15,23,42,.14)',
            '--gradient-start' => '#6366f1',
            '--gradient-end' => '#ec4899',
        ];
    }

    public function defaultDarkTokens(): array
    {
        return [
            '--bg-primary' => '#090d1a',
            '--bg-secondary' => '#111827',
            '--surface-card' => 'rgba(17,24,39,.72)',
            '--text-primary' => '#f8fafc',
            '--text-secondary' => '#cbd5e1',
            '--text-muted' => '#94a3b8',
            '--accent-primary' => '#8b5cf6',
            '--accent-secondary' => '#ec4899',
            '--border-color' => 'rgba(255,255,255,.12)',
            '--gradient-start' => '#8b5cf6',
            '--gradient-end' => '#ec4899',
        ];
    }

    private function defaultSections(): Collection
    {
        $items = [
            ['hero', 'Hello, World!', null, 'hero'],
            ['about', 'About Me', 'A concise overview of my education, experience, and location.', 'grid-3'],
            ['projects', 'Featured Projects', 'Some of my recent work and achievements', 'grid-2'],
            ['lab', 'In the Lab', 'Experimental projects currently in progress', 'grid-2'],
            ['skills', 'Skills & Expertise', 'Technologies and tools I use', 'grid-3'],
            ['qa_achievements', 'QA Achievements', 'Testing impact and automation work', 'grid-3'],
            ['cv', 'Download My Resume', null, 'list'],
            ['contact', 'Contact Me', 'Let us build something useful together.', 'grid-2'],
        ];

        return collect($items)->map(function (array $item, int $index) {
            return new PageSection([
                'key' => $item[0],
                'title' => $item[1],
                'subtitle' => $item[2],
                'is_active' => true,
                'sort_order' => $index,
                'layout_variant' => $item[3],
            ]);
        });
    }
}
