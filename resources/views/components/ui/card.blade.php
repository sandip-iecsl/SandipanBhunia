@props(['variant' => 'glass', 'styles' => null])
@php
    $styles = is_array($styles) ? $styles : [];
    $variant = $styles['variant'] ?? $variant;
    $hover = $styles['hover'] ?? 'lift';
    $accent = $styles['accent_color'] ?? 'var(--accent-primary)';
    $span = $styles['span'] ?? null;
    $classes = match ($variant) {
        'neo' => 'ui-card ui-card-neo',
        'minimal' => 'ui-card ui-card-minimal',
        'glow' => 'ui-card ui-card-glow',
        'elevated' => 'ui-card ui-card-elevated',
        default => 'ui-card ui-card-glass',
    };
@endphp
<div {{ $attributes->class([$classes, 'ui-hover-' . $hover, $span ? 'ui-span-' . $span : '']) }}
     style="--item-accent: {{ $accent }};">
    {{ $slot }}
</div>
