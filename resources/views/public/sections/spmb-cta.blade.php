{{--
SPMB call-to-action section (PRD §8.2, §8.7): a focused admission CTA on
a deep brand panel — one dominant action, quiet supporting text.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Pendaftaran Siswa Baru';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="bg-white" aria-labelledby="spmb-heading-{{ $section->id }}">
    <div class="container-site py-12 sm:py-14">
        <div class="ruled-panel rounded-2xl bg-brand-800 px-8 py-10 text-white sm:px-12 sm:py-12">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-accent-300">SPMB</p>
                    <h3 id="spmb-heading-{{ $section->id }}"
                        class="mt-3 font-display text-2xl font-medium leading-snug text-white sm:text-3xl">
                        {{ $heading }}
                    </h3>
                    @if (!empty($text))
                        <p class="mt-3 leading-relaxed text-sand-200">{{ \App\Support\TeksGambar::render($text) }}</p>
                    @endif
                </div>

                <a href="{{ route('contact.show') }}" class="btn btn-accent btn-lg shrink-0" data-magnetic>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>