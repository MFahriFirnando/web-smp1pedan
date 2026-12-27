{{-- Introduction section (PRD §6.3): short school introduction --}}
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <h2 class="text-2xl font-bold text-brand-900">
        {{ $section->content_json['heading'] ?? 'Tentang Kami' }}
    </h2>
    @if (!empty($section->content_json['text']))
        <p class="mt-3 max-w-3xl leading-relaxed text-slate-600">
            {{ $section->content_json['text'] }}
        </p>
    @endif
</section>