@props(['config', 'projects', 'style' => ''])
<section id="upcoming" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-4">
            @foreach($projects as $project)
                @php $ui = $project->ui_config ?? []; @endphp
                <div class="col-md-6">
                    <x-ui.card :variant="$ui['variant'] ?? 'neo'" :styles="$ui">
                        <h3 class="h5">{{ $project->title }}</h3>
                        <p style="color:var(--text-secondary)">{{ $project->description }}</p>
                        <div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $project->progress_percentage }}%;background:var(--accent-primary)"></div></div>
                        <small style="color:var(--text-muted)">{{ $project->progress_percentage }}% - {{ ucfirst(str_replace('_',' ', $project->status)) }}</small>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </div>
</section>
