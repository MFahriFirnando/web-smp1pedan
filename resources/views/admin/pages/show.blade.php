@extends('layouts.admin')

@section('title', 'Detail Halaman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status: <x-admin.status-badge :status="$page->status" />
            <span class="ml-2 rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                {{ $page->page_type->label() }}
            </span>
        </p>

        <x-admin.workflow-actions :content="$page" prefix="pages" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            <p class="font-mono text-xs text-slate-400">/{{ $page->slug }}</p>

            <h2 class="mt-1 text-xl font-bold text-brand-900">{{ $page->title }}</h2>

            @if ($page->body)
                <div class="prose mt-4 max-w-none text-sm text-slate-700">{!! $page->body !!}</div>
            @endif

            @if ($page->sections->isNotEmpty())
                <section class="mt-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Bagian</h3>
                    <ul class="mt-2 space-y-2 text-sm">
                        @foreach ($page->sections as $section)
                            <li class="rounded-lg border border-sand-200 p-3">
                                <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                                    {{ $sectionTypes[$section->section_type] ?? $section->section_type }}
                                </span>
                                <span class="ml-1 font-medium text-brand-900">{{ $section->content_json['heading'] ?? '—' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside class="rounded-xl border border-sand-200 bg-white p-5 text-sm">
            <h3 class="font-semibold text-brand-900">Meta</h3>
            <dl class="mt-3 space-y-2">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Tipe</dt>
                    <dd class="text-slate-700">{{ $page->page_type->label() }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="text-slate-700">{{ $page->author?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diterbitkan</dt>
                    <dd class="text-slate-700">{{ $page->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Terjadwal</dt>
                    <dd class="text-slate-700">{{ $page->scheduled_for?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-4">
                <x-admin.workflow-actions :content="$page" prefix="pages" />
            </div>
        </aside>
    </div>
@endsection