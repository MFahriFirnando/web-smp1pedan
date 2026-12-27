{{--
Hero section (PRD §8.2): text-led editorial hero. The CMS hero exposes
only heading and text — no hero image field — so the composition relies
on typographic hierarchy, an asymmetric split, and a restrained brand
panel instead of fabricated media.
--}}
@php
    $heading = $section->content_json['heading'] ?? 'Selamat datang';
    $text = $section->content_json['text'] ?? null;
    $schoolName = $school?->official_name ?? 'SMP Negeri 1 Pedan';
    $tagline = $school?->tagline ?? null;
@endphp

<section class="border-b border-sand-200 bg-white" aria-labelledby="hero-beranda">
    <div class="container-site grid items-center gap-10 py-14 sm:py-16 lg:grid-cols-12 lg:gap-12 lg:py-24">
        {{-- Editorial text block --}}
        <div class="lg:col-span-7">
            <p class="eyebrow">{{ $tagline ?: $schoolName }}</p>

            <h2 id="hero-beranda" class="text-display mt-5 max-w-2xl">
                {{ $heading }}
            </h2>

            @if (!empty($text))
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    {{ $text }}
                </p>
            @endif

            {{-- One dominant action, one quiet secondary (PRD §8.2) --}}
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('spmb.show') }}" class="btn btn-accent btn-lg">
                    Informasi SPMB
                </a>
                <a href="{{ route('profile.index') }}" class="btn btn-secondary btn-lg">
                    Profil Sekolah
                </a>
            </div>
        </div>

        {{-- Restrained brand panel with fine ruled structure --}}
        <div class="lg:col-span-5">
            <div class="ruled-panel rounded-2xl bg-brand-800 p-8 sm:p-10">
                <span class="block h-0.5 w-10 bg-accent-400" aria-hidden="true"></span>
                <p class="mt-6 font-display text-2xl font-medium leading-snug text-white sm:text-3xl">
                    {{ $schoolName }}
                </p>
                @if (!empty($tagline))
                    <p class="mt-3 text-sm leading-relaxed text-sand-200">{{ $tagline }}</p>
                @endif
                <dl class="mt-8 grid grid-cols-2 gap-4 border-t border-white/15 pt-6 text-sm">
                    <div>
                        <dt class="text-xs text-sand-300">Jenjang</dt>
                        <dd class="mt-1 font-medium text-white">SMP / Junior High</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-sand-300">Status</dt>
                        <dd class="mt-1 font-medium text-white">Sekolah Negeri</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>