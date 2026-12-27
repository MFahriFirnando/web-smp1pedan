{{-- Advantage section (PRD §6.4): a school advantage card --}}
<section class="mx-auto max-w-6xl px-4 py-4 sm:px-6">
    <div class="rounded-xl border border-sand-200 bg-white p-6 shadow-sm">
        <h3 class="flex items-center gap-2 text-lg font-semibold text-brand-900">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-accent-400/20 text-accent-600" aria-hidden="true">★</span>
            {{ $section->content_json['heading'] ?? 'Keunggulan' }}
        </h3>
        @if (!empty($section->content_json['text']))
            <p class="mt-2 leading-relaxed text-slate-600">{{ $section->content_json['text'] }}</p>
        @endif
    </div>
</section>