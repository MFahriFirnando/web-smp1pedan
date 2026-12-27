{{-- FAQ section (PRD §6.10): frequently asked questions --}}
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h3 class="text-xl font-bold text-brand-900">{{ $section->content_json['heading'] ?? 'Tanya Jawab' }}</h3>
    @if (!empty($section->content_json['text']))
        <div class="prose mt-3 max-w-3xl text-slate-600">
            <p class="whitespace-pre-line">{{ $section->content_json['text'] }}</p>
        </div>
    @endif
</section>