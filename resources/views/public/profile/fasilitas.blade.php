@extends('layouts.public')

@section('title', 'Fasilitas Sekolah')

@section('content')
    <x-public.page-header
        title="Fasilitas Sekolah"
        description="Sarana dan prasarana pembelajaran di SMP Negeri 1 Pedan."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($sections->isNotEmpty())
            <div class="space-y-4">
                @foreach ($sections as $section)
                    <x-public.section :section="$section" />
                @endforeach
            </div>
        @else
            <div class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center">
                <p class="text-slate-500">
                    Daftar fasilitas belum tersedia.
                    <em class="block mt-1 text-sm text-slate-400">Data belum terverifikasi — mohon diganti dengan data resmi sekolah.</em>
                </p>
            </div>
        @endif
    </div>
@endsection