@extends('layouts.admin')

@section('title', 'Detail Berita')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$post->status" />
        </p>

        <x-admin.workflow-actions :content="$post" prefix="news" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            @if ($post->cover)
                <img src="{{ $post->cover->url() }}" alt="{{ $post->cover->alt_text ?: $post->title }}"
                    class="mb-4 w-full rounded-lg object-cover" loading="lazy">
            @endif

            <h2 class="text-xl font-bold text-brand-900">{{ $post->title }}</h2>
            <p class="mt-2 text-slate-600">{{ $post->summary }}</p>

            <div class="prose mt-4 max-w-none text-sm text-slate-700">{!! $post->body !!}</div>
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Meta</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="text-slate-700">{{ $post->category?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="text-slate-700">{{ $post->author?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diterbitkan</dt>
                    <dd class="text-slate-700">{{ $post->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Terjadwal</dt>
                    <dd class="text-slate-700">{{ $post->scheduled_for?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$post" prefix="news" />
            </div>
        </aside>
    </div>
@endsection