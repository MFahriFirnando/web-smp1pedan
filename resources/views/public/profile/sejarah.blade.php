@extends('layouts.public')

@section('title', 'Sejarah Sekolah')

@section('content')
    <x-public.page-header
        title="Sejarah Sekolah"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Sejarah'],
        ]"
    />

    <div class="container-site max-w-4xl py-12 sm:py-16">
        @if ($page?->body)
            <div class="prose max-w-none text-slate-700">{!! $page->body !!}</div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-slate-500">
                Konten sejarah sekolah belum tersedia. <em>Data belum terverifikasi.</em>
            </p>
        @endif
    </div>
@endsection