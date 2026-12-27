@extends('layouts.admin')

@section('title', 'Detail Program')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$program->status" />
            <span class="ml-2 rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                Fase: {{ $program->phase->label() }}
            </span>
        </p>

        <x-admin.workflow-actions :content="$program" prefix="programs" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            @if ($program->cover)
                <img src="{{ $program->cover->url() }}" alt="{{ $program->cover->alt_text ?: $program->title }}"
                    class="mb-4 w-full rounded-lg object-cover" loading="lazy">
            @endif

            <h2 class="text-xl font-bold text-brand-900">{{ $program->title }}</h2>

            @if ($program->summary)
                <p class="mt-2 text-slate-600">{{ $program->summary }}</p>
            @endif

            @if ($program->description)
                <div class="prose mt-4 max-w-none text-sm text-slate-700">{!! $program->description !!}</div>
            @endif

            @if ($program->objective)
                <section class="mt-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Tujuan</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-700">{{ $program->objective }}</p>
                </section>
            @endif

            @if ($program->outcomes)
                <section class="mt-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Hasil / Bukti</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-700">{{ $program->outcomes }}</p>
                </section>
            @endif
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Meta</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Fase</dt>
                    <dd class="text-slate-700">{{ $program->phase->label() }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="text-slate-700">{{ $program->category?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Peserta sasaran</dt>
                    <dd class="text-slate-700">{{ $program->audience ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Jadwal</dt>
                    <dd class="text-slate-700">{{ $program->schedule ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="text-slate-700">{{ $program->author?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diterbitkan</dt>
                    <dd class="text-slate-700">{{ $program->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Terjadwal</dt>
                    <dd class="text-slate-700">{{ $program->scheduled_for?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$program" prefix="programs" />
            </div>
        </aside>
    </div>
@endsection