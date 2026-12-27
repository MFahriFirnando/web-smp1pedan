@extends('layouts.public')

@section('title', 'Pencarian')

@section('content')
    <x-public.page-header
        title="Pencarian"
        description="Cari kegiatan, berita, pengumuman, prestasi, program, dan galeri yang sudah terbit."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pencarian'],
        ]"
    />

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <form method="GET" action="{{ route('search.index') }}" class="flex gap-2" role="search">
            <label for="q" class="sr-only">Kata kunci pencarian</label>
            <input type="search" id="q" name="q" value="{{ $term }}" required maxlength="100"
                placeholder="Cari di situs SMP Negeri 1 Pedan…"
                class="flex-1 rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Cari
            </button>
        </form>

        @if ($term !== '')
            <p class="mt-4 text-sm text-slate-500">
                Menampilkan hasil untuk <strong class="text-brand-800">"{{ $term }}"</strong>.
            </p>

            @php
                $groups = [
                    'Kegiatan' => ['items' => $results['activities'], 'route' => 'activities.show'],
                    'Berita' => ['items' => $results['posts'], 'route' => 'posts.show'],
                    'Pengumuman' => ['items' => $results['announcements'], 'route' => 'announcements.show'],
                    'Prestasi' => ['items' => $results['achievements'], 'route' => 'achievements.show'],
                    'Program' => ['items' => $results['programs'], 'route' => 'programs.show'],
                    'Galeri' => ['items' => $results['galleries'], 'route' => 'galleries.show'],
                ];

                $total = collect($results)->sum(fn ($items) => $items->count());
            @endphp

            @if ($total === 0)
                <p class="mt-8 rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                    Tidak ada hasil untuk "{{ $term }}". Coba kata kunci lain.
                </p>
            @else
                @foreach ($groups as $label => $group)
                    @if ($group['items']->isNotEmpty())
                        <section class="mt-8" aria-label="Hasil {{ $label }}">
                            <h2 class="mb-3 text-lg font-bold text-brand-900">{{ $label }} <span class="text-sm font-normal text-slate-400">({{ $group['items']->count() }})</span></h2>
                            <ul class="space-y-2">
                                @foreach ($group['items'] as $item)
                                    <li>
                                        <a href="{{ route($group['route'], $item) }}"
                                            class="block rounded-lg border border-sand-200 bg-white px-4 py-3 text-sm hover:border-brand-300">
                                            <span class="font-medium text-brand-800">{{ $item->title }}</span>
                                            @if (!empty($item->summary))
                                                <span class="mt-0.5 block line-clamp-1 text-slate-500">{{ $item->summary }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach
            @endif
        @else
            <p class="mt-8 rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Masukkan kata kunci untuk mulai mencari.
            </p>
        @endif
    </div>
@endsection