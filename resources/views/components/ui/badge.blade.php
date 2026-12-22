@props(['color' => null])
<span {{ $attributes->merge(['class' => 'ui-badge']) }}
      @if($color) style="--badge-color: {{ $color }};" @endif>{{ $slot }}</span>
