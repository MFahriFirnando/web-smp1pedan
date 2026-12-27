{{--
Advantage section (PRD §8.2): a school advantage presented as a numbered
editorial entry — structure without decorative icons.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Keunggulan';
    $text = $section->content_json['text'] ?? null;
    $number = $index !== null ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<section class="border-b border-sand-200 bg-white" aria-labelledby="keunggulan-heading-{{ $section->id }}">
    <div class="container-site flex gap-6 py-10 sm:gap-10 sm:py-12">
        @if ($number)
            <span class="font-display text-4xl font-medium leading-none text-accent-500 sm:text-5xl"
                aria-hidden="true">{{ $number }}</span>
        @endif

        <div class="max-w-2xl">
            <h3 id="keunggulan-heading-{{ $section->id }}" class="font-display text-xl font-medium text-brand-900 sm:text-2xl">
                {{ $heading }}
            </h3>
            @if (!empty($text))
                <p class="mt-2.5 leading-relaxed text-slate-600">{{ $text }}</p>
            @endif
        </div>
    </div>
</section>