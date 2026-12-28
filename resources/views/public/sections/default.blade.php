{{--
Fallback renderer for unknown section types (PRD §8.2): a calm editorial
block that keeps unexpected content readable.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Bagian';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="border-b border-sand-200 bg-white" aria-labelledby="bagian-heading-{{ $section->id }}">
    <div class="container-site grid gap-6 py-12 sm:py-14 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <p class="eyebrow">Halaman Sekolah</p>
            <h3 id="bagian-heading-{{ $section->id }}" class="text-section mt-4">{{ $heading }}</h3>
        </div>

        @if (!empty($text))
            <div class="prose max-w-none lg:col-span-8">
                <p class="whitespace-pre-line">{{ \App\Support\TeksGambar::render($text) }}</p>
            </div>
        @endif
    </div>
</section>