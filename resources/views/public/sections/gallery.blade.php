{{-- Gallery section (PRD §6.9): embedded album link / preview --}}
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h3 class="text-xl font-bold text-brand-900">{{ $section->content_json['heading'] ?? 'Galeri' }}</h3>
    @if (!empty($section->content_json['text']))
        <p class="mt-2 text-slate-600">{{ $section->content_json['text'] }}</p>
    @endif
    <a href="{{ route('galleries.index') }}"
        class="mt-4 inline-block rounded-full border border-brand-600 px-5 py-2.5 text-sm font-semibold text-brand-700 hover:bg-brand-50">
        Lihat Semua Galeri
    </a>
</section>