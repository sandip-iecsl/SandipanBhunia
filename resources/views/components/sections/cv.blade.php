@props(['config', 'publicCvs', 'style' => ''])
<section id="cv" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            @foreach($publicCvs as $cv)
                <x-ui.button :href="$cv->download_url" variant="primary" target="_blank">{{ $cv->label }}</x-ui.button>
            @endforeach
        </div>
    </div>
</section>
