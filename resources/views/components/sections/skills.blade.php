@props(['config', 'skills', 'style' => ''])
<section id="skills" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-3">
            @foreach($skills as $skill)
                @php $ui = $skill->ui_config ?? []; @endphp
                <div class="col-sm-6 col-lg-4">
                    <x-ui.card :variant="$ui['variant'] ?? 'minimal'" :styles="$ui">
                        <strong>{{ $skill->name }}</strong>
                        <div class="progress mt-2" style="height:6px"><div class="progress-bar" style="width:{{ $skill->proficiency_percentage }}%;background:var(--accent-primary)"></div></div>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </div>
</section>
