@props(['config', 'settings', 'style' => ''])
<section id="about" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-4">
            @foreach([
                ['Graduation','BCA - Contai College','Education'],
                ['Experience','Full Stack & QA Engineering','Code'],
                ['Location',$settings['location'] ?? 'West Bengal, India','Location'],
            ] as $item)
                <div class="col-md-4">
                    <x-ui.card variant="glass" class="h-100 text-center">
                        <h3 class="h5">{{ $item[0] }}</h3><p style="color:var(--text-secondary)">{{ $item[1] }}</p>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </div>
</section>
