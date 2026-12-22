@extends('admin.layout')
@section('title','Theme Manager')
@section('page-title','UI Builder')
@section('page-description','Manage themes and page layout')
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    @foreach($themes as $theme)
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-5">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold">{{ $theme->name }}</h2>
                    @if($theme->is_active)<span class="text-xs text-green-300">Active</span>@endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.themes.edit',$theme) }}" class="px-3 py-2 bg-indigo-600 rounded">Edit</a>
                </div>
            </div>
            <div class="grid grid-cols-5 gap-2 my-5">
                @foreach(array_slice($theme->light_tokens ?? [],0,5) as $token)
                    <div class="h-10 rounded" style="background:{{ $token }}"></div>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-2">
                @if(!$theme->is_active)<form method="POST" action="{{ route('admin.themes.activate',$theme) }}" class="inline">@csrf<button class="px-3 py-2 bg-green-700 rounded">Activate</button></form>@endif
                <form method="POST" action="{{ route('admin.themes.duplicate',$theme) }}" class="inline">@csrf<button class="px-3 py-2 bg-gray-700 rounded">Duplicate</button></form>
                @if(!$theme->is_active)<form method="POST" action="{{ route('admin.themes.destroy',$theme) }}" onsubmit="return confirm('Delete theme?')">@csrf @method('DELETE')<button class="px-3 py-2 bg-red-700 rounded">Delete</button></form>@endif
            </div>
        </div>
    @endforeach
    <form method="POST" action="{{ route('admin.themes.store') }}" class="bg-gray-800 border border-dashed border-gray-600 rounded-xl p-5">
        @csrf
        <h2 class="font-bold mb-3">Create Theme</h2>
        <input name="name" required placeholder="Theme name" class="w-full px-3 py-2 mb-3 bg-gray-700 border border-gray-600 rounded">
        <select name="copy_from" class="w-full px-3 py-2 mb-3 bg-gray-700 border border-gray-600 rounded">
            <option value="">Use Obsidian Glass</option>
            @foreach($themes as $theme)<option value="{{ $theme->id }}">{{ $theme->name }}</option>@endforeach
        </select>
        <button class="w-full px-4 py-2 bg-indigo-600 rounded">Create</button>
    </form>
</div>
<div class="mt-6 flex gap-3">
    <a href="{{ route('admin.sections.index') }}" class="px-4 py-2 bg-blue-700 rounded">Section Builder</a>
    <form method="POST" action="{{ route('admin.themes.reset') }}" onsubmit="return confirm('Reset themes and sections?')">@csrf<button class="px-4 py-2 bg-orange-700 rounded">Reset to Default</button></form>
</div>
@endsection
