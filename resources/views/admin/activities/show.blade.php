@extends('layouts.admin')

@section('title', 'Detail Kegiatan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">
                Status: <x-admin.status-badge :status="$activity->status" />
            </p>
        </div>

        <x-admin.workflow-actions :content="$activity" prefix="activities" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            @if ($activity->cover)
                <img src="{{ $activity->cover->url() }}" alt="{{ $activity->cover->alt_text ?: $activity->title }}"
                    class="mb-4 w-full rounded-lg object-cover" loading="lazy">
            @endif

            <h2 class="text-xl font-bold text-brand-900">{{ $activity->title }}</h2>
            <p class="mt-2 text-slate-600">{{ $activity->summary }}</p>

            <div class="prose mt-4 max-w-none text-sm text-slate-700">{!! $activity->body !!}</div>
        </div>

        <aside class="space-y-4">
            <div class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
                <h3 class="font-semibold text-brand-900">Meta</h3>
                <dl class="mt-3 space-y-2">
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Kategori</dt>
                        <dd class="text-slate-700">{{ $activity->category?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Mulai</dt>
                        <dd class="text-slate-700">{{ $activity->event_start_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Selesai</dt>
                        <dd class="text-slate-700">{{ $activity->event_end_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Penulis</dt>
                        <dd class="text-slate-700">{{ $activity->author?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Diterbitkan</dt>
                        <dd class="text-slate-700">{{ $activity->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Terjadwal</dt>
                        <dd class="text-slate-700">{{ $activity->scheduled_for?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-sand-200 bg-white p-5">
                <h3 class="text-sm font-semibold text-brand-900">Tindakan</h3>
                <div class="mt-3">
                    <x-admin.workflow-actions :content="$activity" prefix="activities" />
                </div>
            </div>
        </aside>
    </div>
@endsection