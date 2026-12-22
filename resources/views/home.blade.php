@extends('layout')

@section('content')
    @foreach($pageSections as $section)
        @php
            $style = $section->style_overrides ?? [];
            $sectionStyle = collect([
                isset($style['background']) ? 'background:' . $style['background'] : null,
                isset($style['padding']) ? 'padding:' . $style['padding'] : null,
                isset($style['text_color']) ? 'color:' . $style['text_color'] : null,
                isset($style['max_width']) ? 'max-width:' . $style['max_width'] : null,
            ])->filter()->implode(';');
        @endphp
        @switch($section->key)
            @case('hero')
                <x-sections.hero :config="$section" :settings="$settings" :public-cvs="$publicCvs" />
                @break
            @case('about')
                <x-sections.about :config="$section" :settings="$settings" :style="$sectionStyle" />
                @break
            @case('projects')
                <x-sections.projects :config="$section" :projects="$projects" :all-projects="$allProjects" :style="$sectionStyle" />
                @break
            @case('lab')
                <x-sections.lab :config="$section" :projects="$upcomingProjects" :style="$sectionStyle" />
                @break
            @case('skills')
                <x-sections.skills :config="$section" :skills="$skills" :style="$sectionStyle" />
                @break
            @case('qa_achievements')
                <x-sections.qa-achievements :config="$section" :achievements="$qaAchievements" :style="$sectionStyle" />
                @break
            @case('cv')
                <x-sections.cv :config="$section" :public-cvs="$publicCvs" :style="$sectionStyle" />
                @break
            @case('contact')
                <x-sections.contact :config="$section" :settings="$settings" :style="$sectionStyle" />
                @break
        @endswitch
    @endforeach
@endsection
