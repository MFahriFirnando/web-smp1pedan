@extends('layouts.public')

@section('title', $gallery->title)

@section('meta_description', $gallery->seo_description ?: $gallery->description)

@section('content')
    <x-public.page-header
        :title="$gallery->title"
        :description="$gallery->description"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri', 'url' => route('galleries.index')],
            ['label' => $gallery->title],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($gallery->event_date)
            <time class="mb-6 block text-sm text-slate-500">Tanggal acara: {{ $gallery->event_date->translatedFormat('d F Y') }}</time>
        @endif

        {{-- Responsive grid with lightbox (PRD §6.9, §11.5) --}}
        @if ($gallery->items->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($gallery->items as $item)
                    <figure>
                        <button type="button"
                            data-lightbox="{{ $item->media->url() }}"
                            data-lightbox-caption="{{ $item->caption ?: $item->media->alt_text ?: $gallery->title }}"
                            class="block w-full overflow-hidden rounded-lg"
                            aria-label="Perbesar {{ $item->caption ?: $item->media->name }}">
                            <img src="{{ $item->media->url() }}"
                                alt="{{ $item->media->alt_text ?: ($item->caption ?: $gallery->title) }}"
                                class="aspect-square w-full object-cover transition hover:opacity-90"
                                loading="lazy">
                        </button>
                        @if ($item->caption)
                            <figcaption class="mt-1.5 text-xs text-slate-500">{{ $item->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Album ini belum memiliki media.
            </p>
        @endif
    </div>
@endsection