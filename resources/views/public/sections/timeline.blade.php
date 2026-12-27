{{-- Timeline section (PRD §6.10): SPMB timeline / schedule --}}
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h3 class="text-xl font-bold text-brand-900">{{ $section->content_json['heading'] ?? 'Linimasa' }}</h3>
    @if (!empty($section->content_json['text']))
        <p class="mt-2 whitespace-pre-line leading-relaxed text-slate-600">{{ $section->content_json['text'] }}</p>
    @endif
</section>