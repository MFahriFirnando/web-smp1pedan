{{--
Timeline section (PRD §8.2): one chronological entry rendered as a
timeline row — dot on a hairline rail, heading, and supporting text.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Linimasa';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="bg-white" aria-labelledby="linimasa-heading-{{ $section->id }}">
    <div class="container-site">
        <div class="relative ms-2 border-s-2 border-sand-200 ps-6 pb-10 sm:ms-4 sm:ps-8 sm:pb-12">
            <span class="absolute -start-2 top-1.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-accent-400"
                aria-hidden="true"></span>

            <h3 id="linimasa-heading-{{ $section->id }}" class="font-display text-lg font-medium text-brand-900 sm:text-xl">
                {{ $heading }}
            </h3>
            @if (!empty($text))
                <p class="mt-2 max-w-2xl whitespace-pre-line leading-relaxed text-slate-600">{{ \App\Support\TeksGambar::render($text) }}</p>
            @endif
        </div>
    </div>
</section>