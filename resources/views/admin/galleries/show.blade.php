@extends('layouts.admin')

@section('title', 'Detail Album')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$gallery->status" />
        </p>

        <x-admin.workflow-actions :content="$gallery" prefix="galleries" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            @if ($gallery->cover)
                <img src="{{ $gallery->cover->url() }}" alt="{{ $gallery->cover->alt_text ?: $gallery->title }}"
                    class="mb-4 w-full rounded-lg object-cover" loading="lazy">
            @endif

            <h2 class="text-xl font-bold text-brand-900">{{ $gallery->title }}</h2>

            @if ($gallery->event_date)
                <time class="mt-1 block text-sm text-slate-500">
                    Tanggal acara: {{ $gallery->event_date->translatedFormat('d F Y') }}
                </time>
            @endif

            @if ($gallery->description)
                <p class="mt-4 text-sm leading-relaxed text-slate-700">{{ $gallery->description }}</p>
            @endif

            @if ($gallery->items->isNotEmpty())
                <div class="mt-6 grid grid-cols-3 gap-3 sm:grid-cols-4">
                    @foreach ($gallery->items as $item)
                        <figure>
                            <img src="{{ $item->media->url() }}"
                                alt="{{ $item->media->alt_text ?: ($item->caption ?: $gallery->title) }}"
                                class="aspect-square w-full rounded-lg object-cover" loading="lazy">
                            @if ($item->caption)
                                <figcaption class="mt-1 text-xs text-slate-500">{{ $item->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Meta</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="text-slate-700">{{ $gallery->category?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Jumlah media</dt>
                    <dd class="text-slate-700">{{ $gallery->items->count() }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="text-slate-700">{{ $gallery->author?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diterbitkan</dt>
                    <dd class="text-slate-700">{{ $gallery->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$gallery" prefix="galleries" />
            </div>
        </aside>
    </div>
@endsection