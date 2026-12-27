@extends('layouts.public')

@section('title', 'Program Sekolah')

@section('content')
    <x-public.page-header
        title="Program Sekolah"
        description="Program sekolah dengan tujuan, sasaran peserta, jadwal, dan hasil yang terstruktur."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        {{-- Phase filter (PRD §6.5): active vs historical programs --}}
        <form method="GET" action="{{ route('programs.index') }}" class="mb-8 flex flex-wrap items-center gap-3">
            <label for="phase" class="text-sm font-medium text-slate-700">Fase program:</label>
            <select id="phase" name="phase"
                class="rounded-md border-sand-300 bg-white text-sm focus:border-brand-500 focus:ring-brand-500"
                onchange="this.form.submit()">
                <option value="">Semua fase</option>
                @foreach ($phases as $phase)
                    <option value="{{ $phase->value }}" @selected($selectedPhase === $phase->value)>
                        {{ $phase->label() }}
                    </option>
                @endforeach
            </select>
            <noscript><button type="submit" class="rounded-md bg-brand-600 px-4 py-2 text-sm text-white">Terapkan</button></noscript>
        </form>

        @if ($programs->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <x-public.content-card
                        :title="$program->title"
                        :url="route('programs.show', $program)"
                        :summary="$program->summary"
                        :date="$program->phase->label()"
                        :category="$program->category?->name"
                        :image="$program->cover"
                    />
                @endforeach
            </div>

            <div class="mt-8">{{ $programs->links() }}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada program yang diterbitkan.
            </p>
        @endif
    </div>
@endsection