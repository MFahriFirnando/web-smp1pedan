@extends('layouts.public')

@section('title', 'Berita')

@section('content')
    <x-public.page-header
        title="Berita & Artikel"
        description="Kabar dan artikel sekolah: kategori, penulis, dan tautan terkait."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        {{-- Category filter --}}
        @if ($categories->isNotEmpty())
            <form method="GET" action="{{ route('posts.index') }}" class="mb-8 flex flex-wrap items-center gap-3">
                <label for="category" class="text-sm font-medium text-slate-700">Kategori:</label>
                <select id="category" name="category"
                    class="rounded-md border-sand-300 bg-white text-sm focus:border-brand-500 focus:ring-brand-500"
                    onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="rounded-md bg-brand-600 px-4 py-2 text-sm text-white">Terapkan</button></noscript>
            </form>
        @endif

        @if ($posts->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-public.content-card
                        :title="$post->title"
                        :url="route('posts.show', $post)"
                        :summary="$post->summary"
                        :date="$post->published_at?->translatedFormat('d F Y')"
                        :category="$post->category?->name"
                        :image="$post->cover"
                    />
                @endforeach
            </div>

            <div class="mt-8">{{ $posts->links() }}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Belum ada berita yang diterbitkan.
            </p>
        @endif
    </div>
@endsection