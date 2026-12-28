{{--
Introduction section (PRD §8.2): a readable editorial text block — the
school introduction set as a publication opener, with an optional
drop cap on the first paragraph.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Tentang Kami';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="border-b border-sand-200 bg-sand-50" aria-labelledby="pengantar-heading">
    <div class="container-site grid gap-8 py-14 sm:py-16 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-4">
            <p class="eyebrow">Profil Sekolah</p>
            <h2 id="pengantar-heading" class="text-section mt-4">{{ $heading }}</h2>
        </div>

        @if (!empty($text))
            <div class="drop-cap lg:col-span-8">
                <div class="prose max-w-none">
                    <p class="whitespace-pre-line">{{ \App\Support\TeksGambar::render($text) }}</p>
                </div>
            </div>
        @else
            <div class="lg:col-span-8">
                <p class="text-slate-500">
                    Pengantar sekolah belum tersedia.
                    <span class="mt-1 block text-sm text-slate-400">Data belum terverifikasi — mohon diganti dengan konten resmi sekolah.</span>
                </p>
            </div>
        @endif
    </div>
</section>