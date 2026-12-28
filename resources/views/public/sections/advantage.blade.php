{{-- Advantage: heading and text side by side. No numbering, because
     advantages are not a sequence. --}}
@php
    $heading = $section->content_json['heading'] ?? 'Keunggulan';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="bg-white" aria-labelledby="keunggulan-heading-{{ $section->id }}">
    <div class="container-site grid gap-4 border-t border-sand-200 py-12 sm:py-16 lg:grid-cols-2 lg:gap-12">
        <h3 id="keunggulan-heading-{{ $section->id }}" class="text-section">{{ $heading }}</h3>

        @if (!empty($text))
            <p class="max-w-xl text-lg leading-relaxed text-slate-600">{{ \App\Support\TeksGambar::render($text) }}</p>
        @endif
    </div>
</section>
