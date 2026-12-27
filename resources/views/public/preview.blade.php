@extends('layouts.public')

@section('title', 'Pratinjau: '.$item->title)

@section('content')
    {{-- Signed preview (PRD §7.4): time-limited link for authorized
         reviewers; unpublished content is never publicly shareable. --}}
    <div class="border-b border-accent-400 bg-accent-400/10 px-4 py-2 text-center text-sm text-accent-600">
        Mode pratinjau — konten ini belum terbit dan hanya terlihat melalui tautan bertanda tangan.
    </div>

    <x-public.page-header
        :title="$item->title"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pratinjau'],
        ]"
    />

    <div class="container-site max-w-4xl py-12 sm:py-16">
        @if (isset($item->summary) && $item->summary)
            <p class="text-lg font-medium text-brand-800">{{ $item->summary }}</p>
        @endif

        @if (isset($item->body) && $item->body)
            <div class="prose mt-4 max-w-none text-slate-700">{!! $item->body !!}</div>
        @endif

        <div class="mt-8 rounded-lg bg-sand-100 p-4 text-xs text-slate-500">
            Status konten: <strong>{{ $item->status?->label() ?? 'Tidak diketahui' }}</strong>
        </div>
    </div>
@endsection