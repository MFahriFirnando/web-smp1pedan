{{--
FAQ section (PRD §8.2): accessible disclosure rows using native
<details>/<summary> — keyboard operable without JavaScript. The section
heading is the question; the section text is the answer.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Tanya Jawab';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="border-b border-sand-200 bg-white" aria-labelledby="faq-heading-{{ $section->id }}">
    <div class="container-site py-12 sm:py-14">
        <p class="eyebrow">Tanya Jawab</p>

        @if (!empty($text))
            <details class="group mt-5 border-b border-sand-200">
                <summary
                    class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-display text-lg font-medium text-brand-900 transition-colors duration-150 hover:text-brand-600 [&::-webkit-details-marker]:hidden">
                    <span id="faq-heading-{{ $section->id }}">{{ $heading }}</span>
                    <span class="faq-marker shrink-0 text-accent-500" aria-hidden="true">+</span>
                </summary>
                <p class="max-w-2xl pb-5 leading-relaxed text-slate-600">{{ \App\Support\TeksGambar::render($text) }}</p>
            </details>
        @else
            <h3 id="faq-heading-{{ $section->id }}" class="text-section mt-4">{{ $heading }}</h3>
            <p class="mt-4 text-slate-500">
                Jawaban belum tersedia.
                <span class="mt-1 block text-sm text-slate-400">Data belum terverifikasi — mohon diganti dengan konten resmi sekolah.</span>
            </p>
        @endif
    </div>
</section>