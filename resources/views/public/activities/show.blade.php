@extends('layouts.public')

@section('title', $activity->title)

@section('meta_description', $activity->seo_description ?: $activity->summary)

@section('content')
    <x-public.page-header
        :title="$activity->title"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kegiatan', 'url' => route('activities.index')],
            ['label' => $activity->title],
        ]"
    />

    <article class="container-site py-12 sm:py-16">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($activity->cover)
                    <div class="mb-6 overflow-hidden rounded-xl">
                        <img src="{{ $activity->cover->url() }}" alt="{{ $activity->cover->alt_text ?: $activity->title }}"
                            class="w-full rounded-xl object-cover transition-transform duration-500 hover:scale-[1.02]" loading="lazy">
                    </div>
                @endif

                @if ($activity->summary)
                    <p class="text-lg font-medium leading-relaxed text-brand-800">{{ $activity->summary }}</p>
                @endif

                <div class="prose mt-4 max-w-none text-slate-700">{!! $activity->body !!}</div>

                {{-- Share controls (PRD §7.4): native share / clipboard fallback --}}
                <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-sand-200 pt-6">
                    <span class="text-sm font-medium text-slate-600">Bagikan kegiatan ini:</span>
                    <button type="button"
                        data-share="{{ route('activities.show', $activity) }}"
                        data-share-title="{{ $activity->title }}"
                        class="btn btn-secondary btn-sm">
                        Bagikan tautan
                    </button>
                </div>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start" data-reveal="right">
                <div class="sticky-card rounded-xl border border-sand-200 bg-white p-5">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Detail Kegiatan</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        @if ($activity->event_start_at)
                            <div>
                                <dt class="font-medium text-slate-500">Waktu kegiatan</dt>
                                <dd class="mt-0.5 text-slate-700">
                                    {{ $activity->event_start_at->translatedFormat('l, d F Y H:i') }} WIB
                                    @if ($activity->event_end_at)
                                        – {{ $activity->event_end_at->translatedFormat('H:i') }}
                                    @endif
                                </dd>
                            </div>
                        @endif
                        @if ($activity->location)
                            <div>
                                <dt class="font-medium text-slate-500">Lokasi</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $activity->location }}</dd>
                            </div>
                        @endif
                        @if ($activity->organizer)
                            <div>
                                <dt class="font-medium text-slate-500">Penyelenggara</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $activity->organizer }}</dd>
                            </div>
                        @endif
                        @if ($activity->category)
                            <div>
                                <dt class="font-medium text-slate-500">Kategori</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $activity->category->name }}</dd>
                            </div>
                        @endif
                        @if ($activity->tags->isNotEmpty())
                            <div>
                                <dt class="font-medium text-slate-500">Tag</dt>
                                <dd class="mt-1 flex flex-wrap gap-1">
                                    @foreach ($activity->tags as $tag)
                                        <span class="badge badge-neutral">{{ $tag->name }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if ($related->isNotEmpty())
                    <div class="mt-4 rounded-xl border border-sand-200 bg-white p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Kegiatan Lainnya</h2>
                        <ul class="mt-3 space-y-3 text-sm">
                            @foreach ($related as $item)
                                <li>
                                    <a href="{{ route('activities.show', $item) }}" class="text-brand-700 hover:underline">
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </article>
@endsection