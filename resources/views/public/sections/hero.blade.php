{{-- Hero section (PRD §6.2): heading, supporting text, CTA --}}
<section class="bg-gradient-to-br from-brand-700 to-brand-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <h2 class="max-w-3xl text-3xl font-bold leading-tight sm:text-4xl">
            {{ $section->content_json['heading'] ?? 'Selamat datang' }}
        </h2>
        @if (!empty($section->content_json['text']))
            <p class="mt-4 max-w-2xl text-lg text-brand-100">
                {{ $section->content_json['text'] }}
            </p>
        @endif
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('spmb.show') }}"
                class="rounded-full bg-accent-400 px-6 py-3 font-semibold text-brand-900 hover:bg-accent-300">
                Informasi SPMB
            </a>
            <a href="{{ route('profile.index') }}"
                class="rounded-full border border-white/40 px-6 py-3 font-semibold text-white hover:bg-white/10">
                Profil Sekolah
            </a>
        </div>
    </div>
</section>