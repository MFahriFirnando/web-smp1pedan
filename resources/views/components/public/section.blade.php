{{--
Typed page-section renderer (PRD §10.2): sections have validated JSON
payloads instead of arbitrary HTML. Each section type maps to a partial.

Props:
- section: App\Models\PageSection
--}}
@props(['section'])

@php
    $type = $section->section_type;
@endphp

@if ($section->enabled)
    @switch($type)
        @case('hero')
            @include('public.sections.hero', ['section' => $section])
        @break
        @case('introduction')
            @include('public.sections.introduction', ['section' => $section])
        @break
        @case('advantage')
            @include('public.sections.advantage', ['section' => $section])
        @break
        @case('spmb_cta')
            @include('public.sections.spmb-cta', ['section' => $section])
        @break
        @case('timeline')
            @include('public.sections.timeline', ['section' => $section])
        @break
        @case('faq')
            @include('public.sections.faq', ['section' => $section])
        @break
        @case('contact')
            @include('public.sections.contact', ['section' => $section])
        @break
        @case('gallery')
            @include('public.sections.gallery', ['section' => $section])
        @break
        @default
            @include('public.sections.default', ['section' => $section])
    @endswitch
@endif