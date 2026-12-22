@extends('admin.layout')
@section('title','Edit Theme')
@section('page-title','Edit Theme')
@section('page-description','Colors, typography, surfaces and module card styles')
@section('content')
<form method="POST" action="{{ route('admin.themes.update',$theme) }}" id="themeForm">
@csrf @method('PUT')
<div class="grid xl:grid-cols-2 gap-6">
    <div class="space-y-6">
        <input name="name" value="{{ old('name',$theme->name) }}" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded">
        @foreach(['light','dark'] as $mode)
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-5">
                <h2 class="font-bold mb-4">{{ ucfirst($mode) }} Palette</h2>
                <div class="grid md:grid-cols-2 gap-3">
                    @foreach(($theme->{$mode.'_tokens'} ?? []) as $token => $value)
                        @if(str_starts_with($token,'--') && str_contains($token,'color'))
                            <label class="text-sm text-gray-300">{{ $token }}<input data-preview="{{ $mode }}" data-token="{{ $token }}" type="color" name="{{ $mode }}_tokens[{{ $token }}]" value="{{ str_starts_with($value,'#') ? $value : '#6366f1' }}" class="block w-full h-10 mt-1 rounded"></label>
                        @elseif(str_starts_with($token,'--'))
                            <label class="text-sm text-gray-300">{{ $token }}<input data-preview="{{ $mode }}" data-token="{{ $token }}" type="text" name="{{ $mode }}_tokens[{{ $token }}]" value="{{ $value }}" class="w-full mt-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white"></label>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-5">
            <h2 class="font-bold mb-4">Shared Surfaces & Typography</h2>
            <div class="grid md:grid-cols-2 gap-3">
                @foreach($theme->shared_tokens ?? [] as $token => $value)
                    <label class="text-sm text-gray-300">{{ $token }}
                        @if(str_contains($token,'blur'))
                            <input data-preview="shared" data-token="{{ $token }}" type="range" min="0" max="40" step="1" value="{{ (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT) }}" class="w-full mt-1">
                        @elseif(str_contains($token,'opacity'))
                            <input data-preview="shared" data-token="{{ $token }}" type="range" min="0" max="1" step="0.05" value="{{ (float) $value }}" class="w-full mt-1">
                        @elseif(str_contains($token,'scale'))
                            <input data-preview="shared" data-token="{{ $token }}" type="range" min="0.8" max="1.3" step="0.05" value="{{ (float) $value }}" class="w-full mt-1">
                        @elseif(str_contains($token,'radius'))
                            <input data-preview="shared" data-token="{{ $token }}" type="range" min="0" max="48" step="1" value="{{ (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT) }}" class="w-full mt-1">
                        @elseif(str_contains($token,'radius') || str_contains($token,'blur') || str_contains($token,'opacity') || str_contains($token,'scale'))
                            <input data-preview="shared" data-token="{{ $token }}" type="text" name="shared_tokens[{{ $token }}]" value="{{ $value }}" class="w-full mt-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                        @else
                            <input data-preview="shared" data-token="{{ $token }}" type="text" name="shared_tokens[{{ $token }}]" value="{{ $value }}" class="w-full mt-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                        @endif
                    </label>
                @endforeach
            </div>
        </div>
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-5">
            <h2 class="font-bold mb-4">Global Card Styles</h2>
            @foreach($theme->module_styles ?? [] as $module => $styles)
                <div class="grid grid-cols-3 gap-2 mb-3">
                    <span class="py-2">{{ ucfirst(str_replace('_',' ', $module)) }}</span>
                    <select name="module_styles[{{ $module }}][variant]" class="px-2 py-2 bg-gray-700 rounded">
                        @foreach(['glass','neo','minimal','glow','elevated'] as $variant)<option @selected(($styles['variant'] ?? '') === $variant)>{{ $variant }}</option>@endforeach
                    </select>
                    <select name="module_styles[{{ $module }}][hover]" class="px-2 py-2 bg-gray-700 rounded">
                        @foreach(['lift','glow','tilt','none'] as $hover)<option @selected(($styles['hover'] ?? '') === $hover)>{{ $hover }}</option>@endforeach
                    </select>
                </div>
            @endforeach
        </div>
        <button class="px-6 py-3 bg-indigo-600 rounded-lg">Save Theme</button>
    </div>
    <div class="xl:sticky xl:top-6 h-fit">
        <div id="livePreview" class="rounded-2xl p-8 min-h-[420px]" style="background:{{ $theme->dark_tokens['--bg-primary'] ?? '#090d1a' }};color:{{ $theme->dark_tokens['--text-primary'] ?? '#fff' }}">
            <p class="opacity-70">Live preview</p>
            <h2 class="text-4xl font-bold mt-4">Build better products.</h2>
            <p class="mt-3">A live preview of the active design tokens.</p>
            <div class="mt-8 grid sm:grid-cols-2 gap-4">
                <div id="previewCard" class="p-5 rounded-xl" style="background:{{ $theme->dark_tokens['--surface-card'] ?? 'rgba(17,24,39,.72)' }};border:1px solid {{ $theme->dark_tokens['--border-color'] ?? '#334155' }}">Project Card</div>
                <div class="p-5 rounded-xl" style="background:linear-gradient(135deg,{{ $theme->dark_tokens['--gradient-start'] ?? '#8b5cf6' }},{{ $theme->dark_tokens['--gradient-end'] ?? '#ec4899' }}">Primary Action</div>
            </div>
        </div>
    </div>
</div>
</form>
@push('scripts')
<script>
const preview=document.getElementById('livePreview');
document.querySelectorAll('[data-preview]').forEach(input=>{
 input.addEventListener('input',()=>{
  const token=input.dataset.token,value=input.value;
  if(input.dataset.preview==='shared') preview.style.setProperty(token,value);
  else if(input.dataset.preview==='dark'){
    if(token==='--bg-primary') preview.style.background=value;
    if(token==='--text-primary') preview.style.color=value;
    if(token==='--surface-card') preview.querySelector('#previewCard').style.background=value;
    if(token==='--border-color') preview.querySelector('#previewCard').style.borderColor=value;
  }
 });
});
</script>
@endpush
@endsection
