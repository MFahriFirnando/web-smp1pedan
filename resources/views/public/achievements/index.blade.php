@extends('layouts.public')

@section('title', 'Prestasi')

@section('content')
    <x-public.page-header
        title="Arsip Prestasi"
        description="Prestasi sekolah dalam bentuk catatan terstruktur: tingkat, penyelenggara, dan tahun perolehan."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Prestasi'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        {{-- Filters (PRD §6.6): level and year --}}
        <form method="GET" action="{{ route('achievements.index') }}" class="mb-8 flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <label for="level" class="text-sm font-medium text-slate-700">Tingkat:</label>
                <select id="level" name="level"
                    class="rounded-md border-sand-300 bg-white text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Semua tingkat</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->value }}" @selected($selectedLevel === $level->value)>{{ $level->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="year" class="text-sm font-medium text-slate-700">Tahun:</label>
                <select id="year" name="year"
                    class="rounded-md border-sand-300 bg-white text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" @selected($selectedYear == $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="rounded-md bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Terapkan filter
            </button>

            @if ($selectedLevel || $selectedYear)
                <a href="{{ route('achievements.index') }}" class="text-sm text-brand-600 hover:underline">
                    Bersihkan filter
                </a>
            @endif
        </form>

        @if ($achievements->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($achievements as $achievement)
                    <article class="rounded-xl border border-sand-200 bg-white p-5 transition hover:border-brand-300 hover:shadow-md">
                        <a href="{{ route('achievements.show', $achievement) }}">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-full bg-brand-50 px-2 py-0.5 font-medium text-brand-700">
                                    {{ $achievement->level->label() }}
                                </span>
                                @if ($achievement->year)
                                    <time class="text-slate-500">{{ $achievement->year }}</time>
                                @endif
                            </div>

                            <h2 class="mt-2 font-semibold leading-snug text-brand-900">{{ $achievement->title }}</h2>

                            @if ($achievement->award_rank)
                                <p class="mt-1 text-sm font-medium text-accent-600">{{ $achievement->award_rank }}</p>
                            @endif

                            @if ($achievement->organizer)
                                <p class="mt-1 text-sm text-slate-500">{{ $achievement->organizer }}</p>
                            @endif

                            @if (! $achievement->isVerified())
                                <p class="mt-2 inline-block rounded bg-amber-50 px-2 py-0.5 text-xs text-amber-700">
                                    Belum terverifikasi
                                </p>
                            @endif
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $achievements->links() }}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada prestasi yang diterbitkan.
            </p>
        @endif
    </div>
@endsection