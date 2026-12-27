@extends('layouts.public')

@section('title', 'Kegiatan')

@section('content')
    <x-public.page-header
        title="Kegiatan & Acara"
        description="Laporan kegiatan sekolah — satu kegiatan terbit otomatis muncul di arsip, beranda, dan tautan yang bisa dibagikan."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kegiatan'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        {{-- Upcoming events (PRD §6.7) --}}
        @if ($upcoming->isNotEmpty())
            <section class="mb-10" aria-labelledby="agenda-mendatang">
                <h2 id="agenda-mendatang" class="mb-4 text-xl font-bold text-brand-900">Agenda Mendatang</h2>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($upcoming as $activity)
                        <a href="{{ route('activities.show', $activity) }}"
                            class="rounded-xl border-l-4 border-accent-400 border border-sand-200 bg-white p-4 transition hover:shadow-md">
                            <time class="text-xs font-medium uppercase tracking-wide text-accent-600">
                                {{ $activity->event_start_at?->translatedFormat('D, d M Y') }}
                            </time>
                            <h3 class="mt-1 font-semibold leading-snug text-brand-900">{{ $activity->title }}</h3>
                            @if ($activity->location)
                                <p class="mt-1 text-sm text-slate-500">{{ $activity->location }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Completed activity reports (PRD §6.7) --}}
        <section aria-labelledby="laporan-kegiatan">
            <h2 id="laporan-kegiatan" class="mb-4 text-xl font-bold text-brand-900">Laporan Kegiatan</h2>

            @if ($completed->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($completed as $activity)
                        <x-public.content-card
                            :title="$activity->title"
                            :url="route('activities.show', $activity)"
                            :summary="$activity->summary"
                            :date="$activity->event_start_at?->translatedFormat('d F Y')"
                            :category="$activity->category?->name"
                            :image="$activity->cover"
                        />
                    @endforeach
                </div>

                <div class="mt-8">{{ $completed->links() }}</div>
            @else
                <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                    Belum ada laporan kegiatan yang diterbitkan.
                </p>
            @endif
        </section>
    </div>
@endsection