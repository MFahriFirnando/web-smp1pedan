{{-- Hero: large type first, then four shortcuts that rise in one by one. --}}
@php
    $heading = $section->content_json['heading'] ?? 'Selamat datang';
    $text = $section->content_json['text'] ?? null;
    $schoolName = $school?->official_name ?? 'SMP Negeri 1 Pedan';
    $shortcuts = [
        ['Profil Sekolah', 'Kenali sekolah kami', route('profile.index')],
        ['Program', 'Belajar dan ekstrakurikuler', route('programs.index')],
        ['Prestasi', 'Capaian siswa', route('achievements.index')],
        ['Kegiatan', 'Keseharian di sekolah', route('activities.index')],
    ];
@endphp

<section class="bg-white" aria-labelledby="hero-beranda">
    <div class="container-site py-20 text-center sm:py-28 lg:py-32">
        @if ($school?->logo)
            <img src="{{ $school->logo->url() }}" alt="" width="96" height="96"
                class="mx-auto mb-8 size-24 object-contain">
        @endif

        <p class="eyebrow">{{ $schoolName }}</p>

        <h1 id="hero-beranda" class="text-display mx-auto mt-4 max-w-4xl">{{ $heading }}</h1>

        @if (!empty($text))
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">{{ $text }}</p>
        @endif

        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <a href="{{ route('spmb.show') }}" class="btn btn-primary btn-lg">Informasi SPMB</a>
            <a href="{{ route('contact.show') }}" class="btn btn-secondary btn-lg">Hubungi Sekolah</a>
        </div>

        <ul class="mt-20 grid gap-4 text-start sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($shortcuts as [$label, $hint, $url])
                <li>
                    <a href="{{ $url }}" class="card card-hover block h-full p-6">
                        <span class="block text-lg font-semibold text-brand-900">{{ $label }}</span>
                        <span class="mt-1 block text-sm text-slate-600">{{ $hint }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
