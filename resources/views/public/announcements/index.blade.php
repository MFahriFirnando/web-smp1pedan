@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <x-public.page-header
        title="Pengumuman Resmi"
        description="Pengumuman resmi sekolah yang berlaku dalam periode tertentu. Pengumuman yang kedaluwarsa otomatis pindah ke arsip."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman'],
        ]"
    />

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        {{-- Current announcements (PRD §6.8) --}}
        @if ($current->isNotEmpty())
            <ul class="space-y-4">
                @foreach ($current as $announcement)
                    <li>
                        <a href="{{ route('announcements.show', $announcement) }}"
                            class="block rounded-xl border border-sand-200 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-full px-2 py-0.5 font-medium
                                    @class([
                                        'bg-rose-100 text-rose-700' => $announcement->priority->value === 'urgent',
                                        'bg-amber-100 text-amber-700' => $announcement->priority->value === 'important',
                                        'bg-brand-50 text-brand-700' => $announcement->priority->value === 'normal',
                                    ])">
                                    {{ $announcement->priority->label() }}
                                </span>
                                @if ($announcement->published_at)
                                    <time class="text-slate-500">{{ $announcement->published_at->translatedFormat('d F Y') }}</time>
                                @endif
                                @if ($announcement->expires_at)
                                    <span class="text-slate-400">· berlaku sampai {{ $announcement->expires_at->translatedFormat('d F Y') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-2 font-semibold leading-snug text-brand-900">{{ $announcement->title }}</h2>
                            <p class="mt-1 line-clamp-2 text-sm text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160) }}
                            </p>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8">{{ $current->links() }}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada pengumuman yang berlaku saat ini.
            </p>
        @endif

        {{-- Expired notices (PRD §6.8 archive area) --}}
        @if ($expired->isNotEmpty())
            <section class="mt-12" aria-labelledby="pengumuman-arsip">
                <h2 id="pengumuman-arsip" class="mb-4 text-lg font-bold text-brand-900">Pengumuman Arsip (kedaluwarsa)</h2>
                <ul class="space-y-2">
                    @foreach ($expired as $announcement)
                        <li>
                            <a href="{{ route('announcements.show', $announcement) }}"
                                class="flex flex-wrap items-baseline gap-2 rounded-lg border border-sand-200 bg-sand-50 px-4 py-3 text-sm text-slate-600 hover:border-brand-300">
                                <time class="text-xs text-slate-400">{{ $announcement->expires_at?->translatedFormat('d M Y') }}</time>
                                <span class="font-medium text-slate-700">{{ $announcement->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection