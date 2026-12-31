{{--
Gallery section (PRD §8.2): a media-led preview strip. The section data
carries no images, so the composition stays quiet and typographic and
points visitors to the album archive.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Galeri';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="border-b border-sand-200 bg-sand-50" aria-labelledby="galeri-heading-{{ $section->id }}">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-12 sm:py-14 md:flex-row md:items-center">
        <div class="max-w-xl">
            <p class="eyebrow">Dokumentasi</p>
            <h3 id="galeri-heading-{{ $section->id }}" class="text-section mt-4">{{ $heading }}</h3>
            @if (!empty($text))
                <p class="mt-3 leading-relaxed text-slate-600">{{ \App\Support\TeksGambar::render($text) }}</p>
            @endif
        </div>

        <a href="{{ route('galleries.index') }}" class="btn btn-primary shrink-0" data-magnetic>
            Lihat Semua Galeri
        </a>
    </div>
</section>