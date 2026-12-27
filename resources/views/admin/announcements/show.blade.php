@extends('layouts.admin')

@section('title', 'Detail Pengumuman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$announcement->status" />
            @if ($announcement->isExpired())
                <span class="ml-2 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-700">Kedaluwarsa — akan pindah ke arsip</span>
            @endif
        </p>

        <x-admin.workflow-actions :content="$announcement" prefix="announcements" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-full bg-brand-50 px-2 py-0.5 font-medium text-brand-700">
                    {{ $announcement->priority->label() }}
                </span>
                @if ($announcement->audience)
                    <span class="rounded-full bg-sand-100 px-2 py-0.5 text-slate-600">Untuk: {{ $announcement->audience }}</span>
                @endif
            </div>

            <h2 class="text-xl font-bold text-brand-900">{{ $announcement->title }}</h2>

            <div class="prose mt-4 max-w-none text-sm text-slate-700">{!! $announcement->body !!}</div>

            @if ($announcement->attachment)
                <p class="mt-4 text-sm">
                    Lampiran:
                    <a href="{{ $announcement->attachment->url() }}" target="_blank" rel="noopener"
                        class="text-brand-600 hover:underline">{{ $announcement->attachment->name }}</a>
                </p>
            @endif
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Meta</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="text-slate-700">{{ $announcement->author?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Mulai berlaku</dt>
                    <dd class="text-slate-700">{{ $announcement->effective_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Berlaku sampai</dt>
                    <dd class="text-slate-700">{{ $announcement->expires_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diterbitkan</dt>
                    <dd class="text-slate-700">{{ $announcement->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$announcement" prefix="announcements" />
            </div>
        </aside>
    </div>
@endsection