@extends('layouts.admin')

@section('title', 'Detail Prestasi')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$achievement->status" />
            @if ($achievement->isVerified())
                <span class="ml-2 rounded-full bg-emerald-100 px-2 py-0.5 text-xs text-emerald-700">Terverifikasi</span>
            @else
                <span class="ml-2 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-700">Belum terverifikasi</span>
            @endif
        </p>

        <x-admin.workflow-actions :content="$achievement" prefix="achievements" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            <span class="inline-block rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                {{ $achievement->level->label() }}
            </span>

            <h2 class="mt-2 text-xl font-bold text-brand-900">{{ $achievement->title }}</h2>

            @if ($achievement->award_rank)
                <p class="mt-1 font-medium text-accent-600">{{ $achievement->award_rank }}</p>
            @endif

            @if ($achievement->description)
                <p class="mt-4 text-sm leading-relaxed text-slate-700">{{ $achievement->description }}</p>
            @endif

            @if ($achievement->evidence)
                <img src="{{ $achievement->evidence->url() }}"
                    alt="{{ $achievement->evidence->alt_text ?: 'Bukti prestasi' }}"
                    class="mt-4 w-full rounded-lg object-cover" loading="lazy">
            @endif
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Detail</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penerima</dt>
                    <dd class="text-slate-700">{{ $achievement->recipient ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Acara</dt>
                    <dd class="text-slate-700">{{ $achievement->event_name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penyelenggara</dt>
                    <dd class="text-slate-700">{{ $achievement->organizer ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="text-slate-700">{{ $achievement->achieved_on?->translatedFormat('d M Y') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Tahun</dt>
                    <dd class="text-slate-700">{{ $achievement->year ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$achievement" prefix="achievements" />
            </div>
        </aside>
    </div>
@endsection