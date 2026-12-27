@extends('layouts.public')

@section('title', $post->title)

@section('meta_description', $post->seo_description ?: $post->summary)

@section('content')
    <x-public.page-header
        :title="$post->title"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('posts.index')],
            ['label' => $post->title],
        ]"
    />

    <article class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($post->cover)
                    <img src="{{ $post->cover->url() }}" alt="{{ $post->cover->alt_text ?: $post->title }}"
                        class="mb-6 w-full rounded-xl object-cover" loading="lazy">
                @endif

                <div class="mb-4 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toIso8601String() }}">
                            {{ $post->published_at->translatedFormat('d F Y') }}
                        </time>
                    @endif
                    @if ($post->author)
                        <span>· {{ $post->author->name }}</span>
                    @endif
                    @if ($post->category)
                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                            {{ $post->category->name }}
                        </span>
                    @endif
                </div>

                @if ($post->summary)
                    <p class="text-lg font-medium leading-relaxed text-brand-800">{{ $post->summary }}</p>
                @endif

                <div class="prose mt-4 max-w-none text-slate-700">{!! $post->body !!}</div>

                @if ($post->tags->isNotEmpty())
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($post->tags as $tag)
                            <span class="rounded-full bg-sand-100 px-3 py-1 text-xs text-slate-600">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-sand-200 pt-6">
                    <span class="text-sm font-medium text-slate-600">Bagikan berita ini:</span>
                    <button type="button"
                        data-share="{{ route('posts.show', $post) }}"
                        data-share-title="{{ $post->title }}"
                        class="rounded-full border border-brand-600 px-4 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">
                        Bagikan tautan
                    </button>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <aside>
                    <div class="rounded-xl border border-sand-200 bg-white p-5">
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Berita Terkait</h2>
                        <ul class="mt-3 space-y-3 text-sm">
                            @foreach ($related as $item)
                                <li>
                                    <a href="{{ route('posts.show', $item) }}" class="text-brand-700 hover:underline">
                                        {{ $item->title }}
                                    </a>
                                    @if ($item->published_at)
                                        <time class="block text-xs text-slate-400">{{ $item->published_at->translatedFormat('d M Y') }}</time>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            @endif
        </div>
    </article>
@endsection