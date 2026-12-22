@props(['config', 'settings', 'publicCvs'])
<section id="home" style="min-height:75vh;display:flex;align-items:center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 style="font-size:clamp(2.8rem,7vw,5.5rem);line-height:.95">{{ $settings['hero_title'] ?? 'I design and build modern web applications' }}</h1>
                <h2 class="h4 mt-3" style="color:var(--text-secondary)">{{ $settings['hero_subtitle'] ?? '' }}</h2>
                <p class="lead" style="color:var(--text-secondary)">{{ $settings['hero_description'] ?? '' }}</p>
                <div class="d-flex gap-2 mt-4">
                    <x-ui.button href="#projects" variant="primary">View Projects</x-ui.button>
                    <x-ui.button href="#contact" variant="outline">Get in touch</x-ui.button>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                @if(!empty($settings['profile_photo']))
                    <img src="{{ asset($settings['profile_photo']) }}" alt="Profile" class="img-fluid rounded-circle" style="max-width:320px;aspect-ratio:1;object-fit:cover;border:1px solid var(--border-color);box-shadow:var(--card-shadow)">
                @endif
            </div>
        </div>
    </div>
</section>
