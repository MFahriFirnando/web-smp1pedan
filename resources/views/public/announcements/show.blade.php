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

    <article class="container-site max-w-4xl py-12 sm:py-16">
        <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
            <span class="badge @class([
                'bg-rose-50 text-rose-700' => $announcement->priority->value === 'urgent',
                'bg-amber-50 text-amber-700' => $announcement->priority->value === 'important',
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
                <span class="badge badge-neutral">Untuk: {{ $announcement->audience }}</span>
            @endif
        </div>

        <div class="prose max-w-none text-slate-700">{!! $announcement->body !!}</div>

        @if ($announcement->attachment)
            <a href="{{ $announcement->attachment->url() }}" target="_blank" rel="noopener"
                class="btn btn-secondary mt-6">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m21.4 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                Unduh lampiran: {{ $announcement->attachment->name }}
            </a>
        @endif
    </article>
@endsection