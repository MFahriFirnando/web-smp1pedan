{{-- SPMB call-to-action section (PRD §6.10) --}}
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="rounded-xl bg-brand-600 p-8 text-center text-white">
        <h3 class="text-xl font-bold">{{ $section->content_json['heading'] ?? 'Pendaftaran Siswa Baru' }}</h3>
        @if (!empty($section->content_json['text']))
            <p class="mx-auto mt-2 max-w-xl text-brand-100">{{ $section->content_json['text'] }}</p>
        @endif
        <a href="{{ route('contact.show') }}"
            class="mt-6 inline-block rounded-full bg-accent-400 px-6 py-3 font-semibold text-brand-900 hover:bg-accent-300">
            Hubungi Kami
        </a>
    </div>
</section>