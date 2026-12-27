@php
    $heading = $section->content_json['heading'] ?? 'Selamat datang';
    $text = $section->content_json['text'] ?? null;
@endphp
<section class="ruled-panel overflow-hidden bg-brand-800 text-white" aria-labelledby="hero-beranda">
    <div class="container-site grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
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
        </div>
    </div>
</section>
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
