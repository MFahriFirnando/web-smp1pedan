@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- Homepage composition (PRD §6.2, §8.4): editorial sections driven
         by CMS page sections, followed by dynamic content modules. --}}
    @if ($homepage)
        @foreach ($homepage->sections as $section)
            <x-public.section :section="$section" />
        @endforeach
    @endif

    {{-- Latest published activities (PRD §6.7, §7): one source of truth --}}
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6" aria-labelledby="kegiatan-terbaru">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h2 id="kegiatan-terbaru" class="text-2xl font-bold text-brand-900">Kegiatan Terbaru</h2>
                <p class="mt-1 text-sm text-slate-500">Laporan kegiatan sekolah yang baru diterbitkan.</p>
            </div>
            <a href="{{ route('activities.index') }}" class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-800">
                Semua kegiatan →
            </a>
        </div>

        @if ($activities->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($activities as $activity)
                    <x-public.content-card
                        :title="$activity->title"
                        :url="route('activities.show', $activity)"
                        :summary="$activity->summary"
                        :date="$activity->published_at?->translatedFormat('d F Y')"
                        :category="$activity->category?->name"
                        :image="$activity->cover"
                    />
                @endforeach
            </div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada kegiatan yang diterbitkan.
            </p>
        @endif
    </section>

    {{-- Current announcements (PRD §6.8): time-bound notices --}}
    @if ($announcements->isNotEmpty())
        <section class="border-y border-sand-200 bg-white" aria-labelledby="pengumuman-terkini">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <h2 id="pengumuman-terkini" class="text-2xl font-bold text-brand-900">Pengumuman Resmi</h2>
                    <a href="{{ route('announcements.index') }}" class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-800">
                        Semua pengumuman →
                    </a>
                </div>
                <ul class="grid gap-4 md:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <li>
                            <a href="{{ route('announcements.show', $announcement) }}"
                                class="block h-full rounded-xl border border-sand-200 p-5 transition hover:border-brand-300 hover:shadow-sm">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-brand-50 px-2 py-0.5 font-medium text-brand-700">
                                        {{ $announcement->priority->label() }}
                                    </span>
                                    <time class="text-slate-500">{{ $announcement->published_at?->translatedFormat('d F Y') }}</time>
                                </div>
                                <h3 class="mt-2 font-semibold leading-snug text-brand-900">{{ $announcement->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 120) }}
                                </p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Featured achievements (PRD §6.6): structured records --}}
    @if ($achievements->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6" aria-labelledby="prestasi-unggulan">
            <div class="mb-6 flex items-end justify-between gap-4">
                <h2 id="prestasi-unggulan" class="text-2xl font-bold text-brand-900">Prestasi Terbaru</h2>
                <a href="{{ route('achievements.index') }}" class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-800">
                    Semua prestasi →
                </a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($achievements as $achievement)
                    <a href="{{ route('achievements.show', $achievement) }}"
                        class="rounded-xl border border-sand-200 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
                        <span class="inline-block rounded-full bg-accent-400/20 px-2 py-0.5 text-xs font-medium text-accent-600">
                            {{ $achievement->level->label() }}
                        </span>
                        <h3 class="mt-2 font-semibold leading-snug text-brand-900">{{ $achievement->title }}</h3>
                        @if ($achievement->year)
                            <p class="mt-1 text-sm text-slate-500">Tahun {{ $achievement->year }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Latest news (PRD §6.8) --}}
    @if ($posts->isNotEmpty())
        <section class="border-t border-sand-200 bg-white" aria-labelledby="berita-terbaru">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <h2 id="berita-terbaru" class="text-2xl font-bold text-brand-900">Berita Sekolah</h2>
                    <a href="{{ route('posts.index') }}" class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-800">
                        Semua berita →
                    </a>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-public.content-card
                            :title="$post->title"
                            :url="route('posts.show', $post)"
                            :summary="$post->summary"
                            :date="$post->published_at?->translatedFormat('d F Y')"
                            :category="$post->category?->name"
                            :image="$post->cover"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SPMB strip (PRD §6.10) --}}
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6" aria-labelledby="spmb-beranda">
        <div class="flex flex-col items-start justify-between gap-4 rounded-2xl bg-brand-700 p-8 text-white sm:flex-row sm:items-center">
            <div>
                <h2 id="spmb-beranda" class="text-2xl font-bold">Penerimaan Siswa Baru (SPMB)</h2>
                <p class="mt-1 max-w-xl text-brand-100">
                    Informasi lengkap penerimaan siswa baru SMP Negeri 1 Pedan.
                </p>
            </div>
            <a href="{{ route('spmb.show') }}"
                class="shrink-0 rounded-full bg-accent-400 px-6 py-3 font-semibold text-brand-900 hover:bg-accent-300">
                Lihat Informasi SPMB
            </a>
        </div>
    </section>
@endsection