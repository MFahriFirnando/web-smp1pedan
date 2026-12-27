@extends('layouts.public')

@section('title', 'Guru dan Staf')

@section('content')
    <x-public.page-header
        title="Guru dan Staf"
        description="Tenaga pendidik dan kependidikan SMP Negeri 1 Pedan."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Guru & Staf'],
        ]"
    />

    <div class="container-site max-w-4xl py-12 sm:py-16">
        <div class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center">
            <p class="text-slate-500">
                Daftar guru dan staf belum tersedia.
                <em class="block mt-1 text-sm text-slate-400">Data belum terverifikasi — hanya data minimal yang dibutuhkan ditampilkan (PRD §12.6).</em>
            </p>
        </div>
    </div>
@endsection