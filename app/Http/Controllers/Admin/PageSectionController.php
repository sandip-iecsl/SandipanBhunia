<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Services\ThemeService;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function index()
    {
        $sections = PageSection::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.sections.index', compact('sections'));
    }

    public function update(Request $request, PageSection $section)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'layout_variant' => ['required', 'string', 'in:grid-2,grid-3,bento,masonry,list,carousel,hero'],
            'style_overrides' => ['nullable', 'array'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $section->update($data);
        app(ThemeService::class)->flush();

        return back()->with('success', 'Section updated.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:page_sections,id'],
        ]);

        foreach ($data['order'] as $index => $id) {
            PageSection::whereKey($id)->update(['sort_order' => $index]);
        }
        app(ThemeService::class)->flush();

        return response()->json(['success' => true]);
    }
}
