{{-- Fallback renderer for unknown section types (PRD §10.2) --}}
<section class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
    <div class="rounded-xl border border-sand-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-brand-900">
            {{ $section->content_json['heading'] ?? 'Bagian' }}
        </h3>
        @if (!empty($section->content_json['text']))
            <p class="mt-2 text-slate-600">{{ $section->content_json['text'] }}</p>
        @endif
    </div>
</section>