<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::orderByDesc('is_active')->orderBy('name')->get();
        return view('admin.themes.index', compact('themes'));
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'copy_from' => ['nullable', 'integer', 'exists:themes,id'],
        ]);

        $source = isset($data['copy_from']) ? Theme::findOrFail($data['copy_from']) : Theme::where('slug', 'obsidian-glass')->first();
        $theme = Theme::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(6)),
            'light_tokens' => $source?->light_tokens ?? [],
            'dark_tokens' => $source?->dark_tokens ?? [],
            'shared_tokens' => $source?->shared_tokens ?? [],
            'module_styles' => $source?->module_styles ?? [],
            'is_active' => false,
        ]);

        return redirect()->route('admin.themes.edit', $theme)->with('success', 'Theme created.');
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'light_tokens' => ['required', 'array'],
            'dark_tokens' => ['required', 'array'],
            'shared_tokens' => ['required', 'array'],
            'module_styles' => ['nullable', 'array'],
        ]);

        $theme->update($validated);
        app(ThemeService::class)->flush();

        return back()->with('success', 'Theme updated.');
    }

    public function duplicate(Theme $theme)
    {
        $copy = $theme->replicate();
        $copy->name = $theme->name . ' Copy';
        $copy->slug = Str::slug($copy->name) . '-' . Str::lower(Str::random(6));
        $copy->is_active = false;
        $copy->save();

        return redirect()->route('admin.themes.edit', $copy)->with('success', 'Theme duplicated.');
    }

    public function activate(Theme $theme)
    {
        DB::transaction(function () use ($theme) {
            Theme::query()->update(['is_active' => false]);
            $theme->update(['is_active' => true]);
        });
        app(ThemeService::class)->flush();

        return back()->with('success', 'Theme activated.');
    }

    public function destroy(Theme $theme)
    {
        if ((bool) $theme->is_active) {
            return back()->with('error', 'Activate another theme before deleting the active theme.');
        }
        $theme->delete();
        app(ThemeService::class)->flush();

        return back()->with('success', 'Theme deleted.');
    }

    public function reset(ThemeService $themeService)
    {
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\ThemeSeeder',
            '--force' => true,
        ]);
        $themeService->flush();

        return back()->with('success', 'Default themes and sections restored.');
    }
}
