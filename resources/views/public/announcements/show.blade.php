@extends('layouts.public')

@section('title', $announcement->title)

@section('meta_description', $announcement->seo_description ?: \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160))

@section('content')
    <x-public.page-header
        :title="$announcement->title"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => $announcement->title],
        ]"
    />

    <article class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
            <span class="rounded-full px-2 py-0.5 font-medium
                @class([
                    'bg-rose-100 text-rose-700' => $announcement->priority->value === 'urgent',
                    'bg-amber-100 text-amber-700' => $announcement->priority->value === 'important',
                    'bg-brand-50 text-brand-700' => $announcement->priority->value === 'normal',
                ])">
                {{ $announcement->priority->label() }}
            </span>
            @if ($announcement->published_at)
                <time class="text-slate-500">Diterbitkan {{ $announcement->published_at->translatedFormat('d F Y') }}</time>
            @endif
            @if ($announcement->effective_at)
                <span class="text-slate-400">· berlaku mulai {{ $announcement->effective_at->translatedFormat('d F Y') }}</span>
            @endif
            @if ($announcement->expires_at)
                <span class="text-slate-400">· sampai {{ $announcement->expires_at->translatedFormat('d F Y') }}</span>
            @endif
            @if ($announcement->audience)
                <span class="rounded-full bg-sand-100 px-2 py-0.5 text-slate-600">Untuk: {{ $announcement->audience }}</span>
            @endif
        </div>

        <div class="prose max-w-none text-slate-700">{!! $announcement->body !!}</div>

        @if ($announcement->attachment)
            <a href="{{ $announcement->attachment->url() }}" target="_blank" rel="noopener"
                class="mt-6 inline-flex items-center gap-2 rounded-full border border-brand-600 px-5 py-2.5 text-sm font-medium text-brand-700 hover:bg-brand-50">
                <span aria-hidden="true">📎</span>
                Unduh lampiran: {{ $announcement->attachment->name }}
            </a>
        @endif
    </article>
@endsection