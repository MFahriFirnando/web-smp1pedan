@php
    $heading = $section->content_json['heading'] ?? 'Selamat datang';
    $text = $section->content_json['text'] ?? null;
@endphp
<section class="ruled-panel relative overflow-hidden bg-brand-800 text-white" aria-labelledby="hero-beranda">
    <x-public.ornaments />
    <div class="container-site relative grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
        <div>
            <p class="inline-block rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold text-accent-300">{{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}</p>
            <h1 id="hero-beranda" class="text-display mt-6 !text-white">{{ $heading }}</h1>
            @if ($text)
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-brand-100">{{ $text }}</p>
            @endif
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('spmb.show') }}" class="btn btn-accent btn-lg">Informasi SPMB</a>
                <a href="{{ route('profile.index') }}" class="btn btn-quiet btn-lg">Kenali sekolah</a>
            </div>
        </div>
        <div class="relative mx-auto w-full max-w-lg">
            <div class="pentagon absolute -inset-4 bg-accent-400" aria-hidden="true"></div>
            <x-public.photo file="hero.jpg" alt="Gedung SMP Negeri 1 Pedan" class="pentagon aspect-square" />
            <span class="absolute -start-2 top-1/4 -rotate-6 rounded-2xl bg-white px-4 py-2 font-bold text-brand-900 shadow-lg">Pramuka</span>
            <span class="absolute -end-2 bottom-1/4 rotate-6 rounded-2xl bg-flame-500 px-4 py-2 font-bold text-white shadow-lg">PMR</span>
            <span class="absolute bottom-0 start-1/4 rotate-3 rounded-2xl bg-grape-500 px-4 py-2 font-bold text-white shadow-lg">Basket</span>
        </div>
    </div>
</section>
<div class="overflow-hidden bg-sand-50 py-4">
    <div class="-rotate-1 bg-accent-400 py-3">
        <div class="marquee">
            @foreach ([1, 2] as $copy)
                <ul class="flex shrink-0" @if ($copy === 2) aria-hidden="true" @endif>
                    @foreach ([...config('organisasi'), ...config('organisasi')] as $item)
                        <li class="flex items-center gap-6 pe-6 text-lg font-extrabold text-brand-900">{{ $item['name'] }} <span class="pentagon size-4 bg-brand-900" aria-hidden="true"></span></li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</div>
<section class="bg-sand-50" aria-label="Jelajahi">
    <div class="container-site py-10">
        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['Profil', 'Sejarah, visi, dan guru', 'profile.index', 'bg-brand-600'], ['Program', 'Belajar dan ekstrakurikuler', 'programs.index', 'bg-flame-500'], ['Prestasi', 'Capaian siswa', 'achievements.index', 'bg-accent-400'], ['Galeri', 'Foto kegiatan', 'galleries.index', 'bg-brand-900']] as [$label, $hint, $route, $color])
                <li>
                    <a href="{{ route($route) }}" class="card card-hover block h-full p-6">
                        <span class="pentagon mb-5 block size-10 {{ $color }}" aria-hidden="true"></span>
                        <span class="block text-lg font-bold text-brand-900">{{ $label }}</span>
                        <span class="mt-1 block text-sm text-slate-600">{{ $hint }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
