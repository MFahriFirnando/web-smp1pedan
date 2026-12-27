@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
    <x-public.page-header
        title="Galeri Foto & Video"
        description="Album dokumentasi kegiatan sekolah dengan keterangan yang dapat diedit oleh admin."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($galleries->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <a href="{{ route('galleries.show', $gallery) }}"
                        class="group overflow-hidden rounded-xl border border-sand-200 bg-white transition hover:shadow-md">
                        @if ($gallery->cover)
                            <img src="{{ $gallery->cover->url() }}" alt="{{ $gallery->cover->alt_text ?: $gallery->title }}"
                                class="h-48 w-full object-cover transition group-hover:scale-[1.02]" loading="lazy">
                        @else
                            <div class="flex h-48 w-full items-center justify-center bg-brand-50 text-brand-300" aria-hidden="true">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.5-3.5L9 20" />
                                </svg>
                            </div>
                        @endif
                        <div class="p-4">
                            <h2 class="font-semibold text-brand-900">{{ $gallery->title }}</h2>
                            @if ($gallery->event_date)
                                <time class="mt-1 block text-sm text-slate-500">{{ $gallery->event_date->translatedFormat('d F Y') }}</time>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">{{ $galleries->links() }}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada album galeri yang diterbitkan.
            </p>
        @endif
    </div>
@endsection