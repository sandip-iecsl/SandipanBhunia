@php($ui = $uiConfig ?? [])
<details class="rounded-lg border border-gray-700 bg-gray-800 p-4">
    <summary class="cursor-pointer font-semibold text-gray-200">Custom Card Design</summary>
    <div class="grid md:grid-cols-2 gap-4 mt-4">
        <div>
            <label class="block text-sm text-gray-300 mb-1">Card Variant</label>
            <select name="ui_config[variant]" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                @foreach(['glass','neo','minimal','glow','elevated'] as $variant)
                    <option value="{{ $variant }}" @selected(($ui['variant'] ?? 'glass') === $variant)>{{ ucfirst($variant) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-300 mb-1">Hover Effect</label>
            <select name="ui_config[hover]" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                @foreach(['lift','glow','tilt','none'] as $hover)
                    <option value="{{ $hover }}" @selected(($ui['hover'] ?? 'lift') === $hover)>{{ ucfirst($hover) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-300 mb-1">Accent Color</label>
            <input type="color" name="ui_config[accent_color]" value="{{ $ui['accent_color'] ?? '#6366f1' }}" class="h-10 w-full bg-gray-700 rounded">
        </div>
        <div>
            <label class="block text-sm text-gray-300 mb-1">Badge Color</label>
            <input type="color" name="ui_config[badge_color]" value="{{ $ui['badge_color'] ?? '#6366f1' }}" class="h-10 w-full bg-gray-700 rounded">
        </div>
        <div>
            <label class="block text-sm text-gray-300 mb-1">Bento Span</label>
            <select name="ui_config[span]" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                @foreach(['','wide','tall'] as $span)
                    <option value="{{ $span }}" @selected(($ui['span'] ?? '') === $span)>{{ $span ?: 'Default' }}</option>
                @endforeach
            </select>
        </div>
    </div>
</details>
