<?php

namespace Database\Seeders;

use App\Models\PageSection;
use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $shared = [
            '--card-radius' => '18px',
            '--card-blur' => '16px',
            '--card-shadow' => '0 18px 45px rgba(15,23,42,.18)',
            '--card-border-width' => '1px',
            '--card-opacity' => '.82',
            '--btn-radius' => '999px',
            '--hover-transform' => 'translateY(-6px)',
            '--font-heading' => 'Inter',
            '--font-body' => 'Inter',
            '--font-scale' => '1',
        ];

        $presets = [
            [
                'name' => 'Obsidian Glass',
                'slug' => 'obsidian-glass',
                'active' => true,
                'light' => ['--bg-primary' => '#eef2ff', '--bg-secondary' => '#e0e7ff', '--surface-card' => 'rgba(255,255,255,.76)', '--text-primary' => '#111827', '--text-secondary' => '#475569', '--text-muted' => '#64748b', '--accent-primary' => '#6366f1', '--accent-secondary' => '#ec4899', '--border-color' => 'rgba(99,102,241,.24)', '--gradient-start' => '#6366f1', '--gradient-end' => '#ec4899'],
                'dark' => ['--bg-primary' => '#090d1a', '--bg-secondary' => '#111827', '--surface-card' => 'rgba(17,24,39,.72)', '--text-primary' => '#f8fafc', '--text-secondary' => '#cbd5e1', '--text-muted' => '#94a3b8', '--accent-primary' => '#8b5cf6', '--accent-secondary' => '#ec4899', '--border-color' => 'rgba(255,255,255,.12)', '--gradient-start' => '#8b5cf6', '--gradient-end' => '#ec4899'],
            ],
            [
                'name' => 'Minimal Editorial',
                'slug' => 'minimal-editorial',
                'active' => false,
                'light' => ['--bg-primary' => '#fafaf9', '--bg-secondary' => '#f5f5f4', '--surface-card' => '#ffffff', '--text-primary' => '#1c1917', '--text-secondary' => '#57534e', '--text-muted' => '#78716c', '--accent-primary' => '#2563eb', '--accent-secondary' => '#64748b', '--border-color' => '#d6d3d1', '--gradient-start' => '#2563eb', '--gradient-end' => '#64748b'],
                'dark' => ['--bg-primary' => '#18181b', '--bg-secondary' => '#27272a', '--surface-card' => '#202024', '--text-primary' => '#fafafa', '--text-secondary' => '#d4d4d8', '--text-muted' => '#a1a1aa', '--accent-primary' => '#60a5fa', '--accent-secondary' => '#a1a1aa', '--border-color' => '#3f3f46', '--gradient-start' => '#60a5fa', '--gradient-end' => '#a1a1aa'],
            ],
            [
                'name' => 'Cyber Bento',
                'slug' => 'cyber-bento',
                'active' => false,
                'light' => ['--bg-primary' => '#e0f2fe', '--bg-secondary' => '#c4b5fd', '--surface-card' => 'rgba(255,255,255,.88)', '--text-primary' => '#172554', '--text-secondary' => '#334155', '--text-muted' => '#64748b', '--accent-primary' => '#7c3aed', '--accent-secondary' => '#06b6d4', '--border-color' => '#312e81', '--gradient-start' => '#7c3aed', '--gradient-end' => '#06b6d4'],
                'dark' => ['--bg-primary' => '#08081b', '--bg-secondary' => '#181136', '--surface-card' => 'rgba(30,27,75,.78)', '--text-primary' => '#ede9fe', '--text-secondary' => '#c4b5fd', '--text-muted' => '#a78bfa', '--accent-primary' => '#a78bfa', '--accent-secondary' => '#22d3ee', '--border-color' => 'rgba(167,139,250,.35)', '--gradient-start' => '#a78bfa', '--gradient-end' => '#22d3ee'],
            ],
        ];

        foreach ($presets as $preset) {
            Theme::updateOrCreate(
                ['slug' => $preset['slug']],
                [
                    'name' => $preset['name'],
                    'light_tokens' => $preset['light'],
                    'dark_tokens' => $preset['dark'],
                    'shared_tokens' => $shared,
                    'module_styles' => [
                        'projects' => ['variant' => 'glass', 'hover' => 'lift', 'border' => 'solid'],
                        'lab' => ['variant' => 'neo', 'hover' => 'lift', 'border' => 'solid'],
                        'skills' => ['variant' => 'minimal', 'hover' => 'lift', 'border' => 'hairline'],
                        'qa_achievements' => ['variant' => 'glow', 'hover' => 'glow', 'border' => 'gradient'],
                    ],
                    'is_active' => $preset['active'],
                ]
            );
        }

        $sections = [
            ['hero', 'Hello, World!', null, 'hero'],
            ['about', 'About Me', 'A concise overview of my education, experience, and location.', 'grid-3'],
            ['projects', 'Featured Projects', 'Some of my recent work and achievements', 'grid-2'],
            ['lab', 'In the Lab', 'Experimental projects currently in progress', 'grid-2'],
            ['skills', 'Skills & Expertise', 'Technologies and tools I use', 'grid-3'],
            ['qa_achievements', 'QA Achievements', 'Testing impact and automation work', 'grid-3'],
            ['cv', 'Download My Resume', null, 'list'],
            ['contact', 'Contact Me', 'Let us build something useful together.', 'grid-2'],
        ];

        foreach ($sections as $index => $section) {
            PageSection::updateOrCreate(
                ['key' => $section[0]],
                ['title' => $section[1], 'subtitle' => $section[2], 'is_active' => true, 'sort_order' => $index, 'layout_variant' => $section[3], 'style_overrides' => []]
            );
        }

        Cache::forget('active_theme');
        Cache::forget('active_page_sections');
    }
}
