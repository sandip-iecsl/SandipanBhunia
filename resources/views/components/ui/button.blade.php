@props(['href' => null, 'variant' => 'primary'])
@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'ui-button ui-button-' . $variant]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => 'ui-button ui-button-' . $variant]) }}>{{ $slot }}</button>
@endif
