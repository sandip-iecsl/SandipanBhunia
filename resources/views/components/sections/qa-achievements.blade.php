@props(['config', 'achievements', 'style' => ''])
<section id="achievements" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-4">
            @foreach($achievements as $achievement)
                @php $ui = $achievement->ui_config ?? []; @endphp
                <div class="col-md-4">
                    <x-ui.card :variant="$ui['variant'] ?? 'glow'" :styles="$ui">
                        <div class="h2">{{ $achievement->tool_icon }}</div>
                        <h3 class="h5">{{ $achievement->title }}</h3>
                        <p style="color:var(--text-secondary)">{{ $achievement->description }}</p>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </div>
</section>
