@props(['config', 'projects', 'allProjects', 'style' => ''])
<section id="projects" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-4">
            @foreach($projects as $project)
                @php $ui = $project->ui_config ?? []; @endphp
                <div class="col-lg-6">
                    <x-ui.card :variant="$ui['variant'] ?? 'glass'" :styles="$ui">
                        @if($project->image)<img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-100 mb-3" style="height:190px;object-fit:cover;border-radius:calc(var(--card-radius)/1.5)">@endif
                        <h3 class="h5">{{ $project->title }}</h3>
                        <p style="color:var(--text-secondary)">{{ $project->description }}</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($project->tech_stack_array as $tech)<x-ui.badge :color="$ui['badge_color'] ?? null">{{ trim($tech) }}</x-ui.badge>@endforeach
                        </div>
                        <div class="d-flex gap-3">
                            @if($project->github_link)<a href="{{ $project->github_link }}" target="_blank" style="color:var(--text-primary)">GitHub</a>@endif
                            @if($project->live_link)<a href="{{ $project->live_link }}" target="_blank" style="color:var(--text-primary)">Live Demo</a>@endif
                        </div>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </div>
</section>
