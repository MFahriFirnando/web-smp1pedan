@extends('layouts.public')
@section('title', 'Organisasi')
@section('content')
    <x-public.page-header title="Organisasi & Ekstrakurikuler" description="Temukan tempat untuk berlatih, berteman, dan berani tampil." :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Organisasi']]" />
    @foreach (collect(config('organisasi'))->groupBy('group') as $group => $items)
        <section class="{{ $loop->odd ? 'bg-white' : 'bg-sand-100' }}" aria-labelledby="grup-{{ $loop->index }}">
            <div class="container-site py-16 sm:py-24">
                <h2 id="grup-{{ $loop->index }}" class="text-section">{{ $group }}</h2>
                <ul class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $item)
                        <li id="{{ $item['slug'] }}">
                            <article class="card card-hover group flex h-full flex-col overflow-hidden">
                                <x-public.photo :file="$item['slug'].'.jpg'" :alt="'Kegiatan '.$item['name']" class="aspect-[4/3] transition-transform duration-500 group-hover:scale-[1.04]" />
                                <div class="relative flex-1 p-6 pt-10">
                                    <span class="pentagon absolute -top-8 start-6 grid size-16 place-items-center text-lg font-extrabold text-white {{ $item['color'] }}" aria-hidden="true">{{ mb_substr($item['name'], 0, 1) }}</span>
                                    <h3 class="text-2xl font-extrabold">{{ $item['name'] }}</h3>
                                    <p class="text-sm font-semibold text-brand-600">{{ $item['full'] }}</p>
                                    <p class="mt-3 text-slate-600">{{ $item['text'] }}</p>
                                    <ul class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($item['tags'] as $tag)
                                            <li class="badge badge-brand">{{ $tag }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach
@endsection
