{{--
Typed page-section renderer (PRD §8.2, §12): sections have validated JSON
payloads instead of arbitrary HTML. Each section type maps to a partial.

Props:
- section: App\Models\PageSection
- school?: App\Models\SchoolProfile|null (optional identity for hero)
- index?: int|null (1-based position, used for editorial numbering)
--}}
@props(['section', 'school' => null, 'index' => null])

@if ($section->enabled)
    @php
        $type = $section->section_type;
        $sectionData = ['section' => $section, 'school' => $school, 'index' => $index];
    @endphp

    @switch($type)
        @case('hero')
            @include('public.sections.hero', $sectionData)
            @break
        @case('introduction')
            @include('public.sections.introduction', $sectionData)
            @break
        @case('advantage')
            @include('public.sections.advantage', $sectionData)
            @break
        @case('spmb_cta')
            @include('public.sections.spmb-cta', $sectionData)
            @break
        @case('timeline')
            @include('public.sections.timeline', $sectionData)
            @break
        @case('faq')
            @include('public.sections.faq', $sectionData)
            @break
        @case('contact')
            @include('public.sections.contact', $sectionData)
            @break
        @case('gallery')
            @include('public.sections.gallery', $sectionData)
            @break
        @default
            @include('public.sections.default', $sectionData)
    @endswitch
@endif