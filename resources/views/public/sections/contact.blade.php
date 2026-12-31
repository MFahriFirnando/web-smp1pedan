{{--
Contact section (PRD §8.2): a focused contact call-to-action — heading,
supporting text, and one clear action to the contact form.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Kontak Kami';
    $text = $section->content_json['text'] ?? null;
@endphp

<section class="border-b border-sand-200 bg-white" aria-labelledby="kontak-heading-{{ $section->id }}">
    <div class="container-site grid items-center gap-6 py-12 sm:py-14 md:grid-cols-12">
        <div class="md:col-span-8">
            <p class="eyebrow">Hubungi Sekolah</p>
            <h3 id="kontak-heading-{{ $section->id }}" class="text-section mt-4">{{ $heading }}</h3>
            @if (!empty($text))
                <p class="mt-3 max-w-2xl whitespace-pre-line leading-relaxed text-slate-600">{{ \App\Support\TeksGambar::render($text) }}</p>
            @endif
        </div>

        <div class="md:col-span-4 md:text-end">
            <a href="{{ route('contact.show') }}" class="btn btn-primary" data-magnetic>
                Kirim Pesan
            </a>
        </div>
    </div>
</section>