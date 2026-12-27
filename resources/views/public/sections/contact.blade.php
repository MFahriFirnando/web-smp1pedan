{{-- Contact section (PRD §6.11): contact details block --}}
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="rounded-xl border border-sand-200 bg-white p-6">
        <h3 class="text-xl font-bold text-brand-900">{{ $section->content_json['heading'] ?? 'Kontak Kami' }}</h3>
        @if (!empty($section->content_json['text']))
            <p class="mt-2 whitespace-pre-line text-slate-600">{{ $section->content_json['text'] }}</p>
        @endif
        <a href="{{ route('contact.show') }}"
            class="mt-4 inline-block rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
            Kirim Pesan
        </a>
    </div>
</section>