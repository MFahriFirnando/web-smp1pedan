@extends('layouts.public')

@section('title', 'Struktur Organisasi')

@section('content')
    <x-public.page-header
        title="Struktur Organisasi"
        description="Susunan pimpinan dan tata kelola sekolah."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Struktur'],
        ]"
    />

    <div class="container-site max-w-4xl py-12 sm:py-16">
        <div class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center">
            <p class="text-slate-500">
                Bagan struktur organisasi belum tersedia.
                <em class="block mt-1 text-sm text-slate-400">Data belum terverifikasi — akan diisi setelah sekolah mengonfirmasi struktur resmi.</em>
            </p>
        </div>

        @if ($school?->principal_name)
            <div class="mt-6 rounded-xl border border-sand-200 bg-white p-6">
                <h2 class="font-semibold text-brand-900">Kepala Sekolah</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $school->principal_name }}</p>
                @if ($school->principal_message)
                    <p class="mt-3 border-l-4 border-brand-200 pl-4 text-sm italic text-slate-600">
                        "{{ $school->principal_message }}"
                    </p>
                @endif
            </div>
        @endif
    </div>
@endsection