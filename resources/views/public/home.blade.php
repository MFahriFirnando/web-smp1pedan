@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- Page-wide scroll scrub (top to bottom): the fixed rail pentagon
         travels its track and turns while the document scrolls from the
         first pixel to the last, driven by scroll(root) in app.css. --}}
    <div class="home-scrub" aria-hidden="true">
        <div class="home-scrub__rail">
            <span class="home-scrub__label">Gulir</span>
            <span class="home-scrub__meter">
                <span class="home-scrub__track">
                    <span class="home-scrub__fill" data-scrub="fill"></span>
                </span>
                <span class="home-scrub__rotor" data-scrub="rotor"><span class="pentagon"></span></span>
            </span>
        </div>
    </div>

    {{-- Homepage composition (PRD §6.2, §8.4): editorial sections driven
         by CMS page sections, followed by dynamic content modules. Each
         module uses a distinct composition so the page never reads as
         one repeated card grid. --}}
    @if ($homepage)
        @foreach ($homepage->sections as $section)
            <x-public.section :section="$section" :school="$school" :index="$loop->index + 1" />
        @endforeach
    @endif

    @include('public.sections.life')
    @include('public.sections.reel')

    {{-- Latest published activities (PRD §6.7): a lead story plus a
         quiet list — an editorial spread, not four identical cards. --}}
    <section class="bg-white" data-reveal aria-labelledby="kegiatan-terbaru">
        <div class="container-site py-20 sm:py-28">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Kegiatan</p>
                    <h2 id="kegiatan-terbaru" class="text-section mt-3">Kegiatan Terbaru</h2>
                </div>
                <a href="{{ route('activities.index') }}" class="btn btn-ghost btn-sm shrink-0">
                    Semua kegiatan
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            @if ($activities->isNotEmpty())
                <div class="mt-8 grid gap-8 lg:grid-cols-12">
                    @foreach ($activities as $activity)
                        @if ($loop->first)
                            {{-- Lead story: image on top, generous title --}}
                            <article class="card card-hover group overflow-hidden lg:col-span-7">
                                <a href="{{ route('activities.show', $activity) }}" class="block overflow-hidden">
                                    @if ($activity->cover)
                                        <img src="{{ $activity->cover->url() }}"
                                            alt="{{ $activity->cover->alt_text ?: $activity->title }}"
                                            class="aspect-[16/9] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                            loading="lazy">
                                    @else
                                        <div class="flex aspect-[16/9] w-full items-center justify-center bg-brand-50 text-brand-300"
                                            aria-hidden="true">
                                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.5">
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.5-3.5L9 20" />
                                            </svg>
                                        </div>
                                    @endif
                                </a>
                                <div class="p-6">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        @if ($activity->category)
                                            <span class="badge badge-brand">{{ $activity->category->name }}</span>
                                        @endif
                                        @if ($activity->published_at)
                                            <time class="text-slate-500">
                                                {{ $activity->published_at->translatedFormat('d F Y') }}
                                            </time>
                                        @endif
                                    </div>
                                    <h3 class="mt-3 font-display text-2xl font-medium leading-snug text-brand-900">
                                        <a href="{{ route('activities.show', $activity) }}"
                                            class="transition-colors duration-150 hover:text-brand-600">
                                            {{ $activity->title }}
                                        </a>
                                    </h3>
                                    @if ($activity->summary)
                                        <p class="mt-2.5 leading-relaxed text-slate-600">
                                            {{ \Illuminate\Support\Str::limit($activity->summary, 180) }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @else
                            {{-- Supporting items: compact rows with a small thumb --}}
                            <div class="lg:col-span-5">
                                <ul class="divide-y divide-sand-100">
                                    @foreach ($activities->slice($loop->index)->take(3) as $sub)
                                        <li>
                                            <a href="{{ route('activities.show', $sub) }}"
                                                class="group flex gap-4 py-4 transition-colors duration-150 hover:bg-sand-50">
                                                @if ($sub->cover)
                                                    <img src="{{ $sub->cover->url() }}"
                                                        alt="{{ $sub->cover->alt_text ?: $sub->title }}"
                                                        class="h-16 w-16 shrink-0 rounded-lg object-cover"
                                                        loading="lazy">
                                                @else
                                                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-300"
                                                        aria-hidden="true">
                                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.5">
                                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                                            <circle cx="9" cy="9" r="2" />
                                                            <path d="m21 15-3.5-3.5L9 20" />
                                                        </svg>
                                                    </span>
                                                @endif
                                                <span class="min-w-0">
                                                    <span class="block text-xs text-slate-500">
                                                        {{ $sub->published_at?->translatedFormat('d F Y') }}
                                                    </span>
                                                    <span class="mt-1 block font-display text-base font-medium leading-snug text-brand-900 transition-colors duration-150 group-hover:text-brand-600">
                                                        {{ $sub->title }}
                                                    </span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="mt-8 rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                    Belum ada kegiatan yang diterbitkan.
                </p>
            @endif
        </div>
    </section>

    {{-- Current announcements (PRD §6.8): a noticeboard of rows with
         priority labels — not cards, because these are time-bound
         official notices. --}}
    @if ($announcements->isNotEmpty())
        <section class="bg-sand-50" data-reveal aria-labelledby="pengumuman-terkini">
            <div class="container-site py-20 sm:py-28">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Informasi Resmi</p>
                        <h2 id="pengumuman-terkini" class="text-section mt-3">Pengumuman Resmi</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="btn btn-ghost btn-sm shrink-0">
                        Semua pengumuman
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <ul class="card mt-8 divide-y divide-sand-100 overflow-hidden">
                    @foreach ($announcements as $announcement)
                        <li>
                            <a href="{{ route('announcements.show', $announcement) }}"
                                class="group flex flex-col gap-2 p-5 transition-colors duration-150 hover:bg-brand-50/60 sm:flex-row sm:items-center sm:gap-6">
                                <div class="flex shrink-0 items-center gap-3 sm:w-44 sm:flex-col sm:items-start sm:gap-1">
                                    <span class="{{ $announcement->priority->value === 'urgent' ? 'badge badge-danger' : 'badge badge-brand' }}">
                                        {{ $announcement->priority->label() }}
                                    </span>
                                    @if ($announcement->published_at)
                                        <time class="text-xs text-slate-500">
                                            {{ $announcement->published_at->translatedFormat('d M Y') }}
                                        </time>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-display text-lg font-medium leading-snug text-brand-900">
                                        {{ $announcement->title }}
                                    </h3>
                                    <p class="mt-1 line-clamp-1 text-sm text-slate-600">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 140) }}
                                    </p>
                                </div>
                                <span aria-hidden="true"
                                    class="hidden shrink-0 text-brand-400 transition-transform duration-150 group-hover:translate-x-0.5 sm:block">→</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Featured achievements (PRD §6.6): structured records shown as a
         simple ledger — level, title, year — with an editorial number
         column. --}}
    @if ($achievements->isNotEmpty())
        <section class="bg-white" data-reveal aria-labelledby="prestasi-unggulan">
            <div class="container-site py-20 sm:py-28">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Rekor Sekolah</p>
                        <h2 id="prestasi-unggulan" class="text-section mt-3">Prestasi Terbaru</h2>
                    </div>
                    <a href="{{ route('achievements.index') }}" class="btn btn-ghost btn-sm shrink-0">
                        Semua prestasi
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <ol class="mt-8 space-y-px overflow-hidden rounded-xl border border-sand-200">
                    @foreach ($achievements as $achievement)
                        <li>
                            <a href="{{ route('achievements.show', $achievement) }}"
                                class="group flex items-baseline gap-4 bg-white px-5 py-4 transition-colors duration-150 hover:bg-brand-50/60 sm:gap-8 sm:px-6">
                                <span class="badge badge-neutral shrink-0">{{ $achievement->level->label() }}</span>
                                <span class="min-w-0 flex-1 font-display text-base font-medium leading-snug text-brand-900 transition-colors duration-150 group-hover:text-brand-600 sm:text-lg">
                                    {{ $achievement->title }}
                                </span>
                                @if ($achievement->year)
                                    <span class="shrink-0 text-sm tabular-nums text-slate-500">{{ $achievement->year }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Page-wide scroll scrub ribbon: slides across the viewport as the
         document scrolls from the very top to the very bottom. --}}
    <section class="home-scrub-ribbon" aria-hidden="true">
        <div class="home-scrub-ribbon__track" data-scrub="ribbon">
            @foreach (range(1, 6) as $copy)
                <span class="home-scrub-ribbon__item">
                    <span>Belajar</span>
                    <svg width="34" height="34" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                    <span>Berkarakter</span>
                    <svg width="34" height="34" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                    <span>Berkarya</span>
                    <svg width="34" height="34" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                </span>
            @endforeach
        </div>
    </section>

    {{-- Latest news (PRD §6.8): reuses the shared content card for a
         consistent archive entry rhythm. --}}
    @if ($posts->isNotEmpty())
        <section class="bg-sand-50" data-reveal aria-labelledby="berita-terbaru">
            <div class="container-site py-20 sm:py-28">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Kabar Sekolah</p>
                        <h2 id="berita-terbaru" class="text-section mt-3">Berita Sekolah</h2>
                    </div>
                    <a href="{{ route('posts.index') }}" class="btn btn-ghost btn-sm shrink-0">
                        Semua berita
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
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

    {{-- SPMB strip (PRD §6.10): the standing admission call-to-action on
         a deep brand panel with the ruled texture used elsewhere. --}}
    <section class="bg-white" data-reveal aria-labelledby="spmb-beranda">
        <div class="container-site py-20 sm:py-28">
            <div class="ruled-panel rounded-2xl bg-brand-800 px-8 py-10 text-white sm:px-12 sm:py-12" data-reveal="zoom">
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-accent-300">Penerimaan Siswa Baru</p>
                        <h2 id="spmb-beranda" class="mt-3 font-display text-2xl font-medium leading-snug text-white sm:text-3xl">
                            Bergabung dengan {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}
                        </h2>
                        <p class="mt-3 leading-relaxed text-sand-200">
                            Informasi lengkap penerimaan siswa baru — jadwal, persyaratan, dan cara mendaftar.
                        </p>
                    </div>
                    <a href="{{ route('spmb.show') }}" class="btn btn-accent btn-lg shrink-0" data-magnetic>
                        Lihat Informasi SPMB
                    </a>
                </div>
            </div>
        </div>
    </section>
    @include('public.sections.ask')
@endsection