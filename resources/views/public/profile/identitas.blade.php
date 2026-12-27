@extends('layouts.public')

@section('title', 'Identitas Sekolah')

@section('content')
    <x-public.page-header
        title="Identitas Sekolah"
        description="Data identitas resmi sekolah. Data yang belum terverifikasi ditandai secara eksplisit."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Identitas'],
        ]"
    />

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <dl class="divide-y divide-sand-200 rounded-xl border border-sand-200 bg-white">
            @php
                $fields = [
                    'Nama resmi' => $school?->official_name,
                    'Tagline' => $school?->tagline,
                    'Alamat' => $school?->address,
                    'Telepon' => $school?->phone,
                    'Email' => $school?->email,
                    'Kepala sekolah' => $school?->principal_name,
                ];
            @endphp

            @foreach ($fields as $label => $value)
                <div class="flex flex-col gap-1 p-4 sm:flex-row sm:gap-6">
                    <dt class="w-48 shrink-0 text-sm font-semibold text-brand-800">{{ $label }}</dt>
                    <dd class="text-sm text-slate-600">
                        @if ($value)
                            {{ $value }}
                        @else
                            <span class="italic text-slate-400">Belum terverifikasi — mohon diganti dengan data resmi sekolah.</span>
                        @endif
                    </dd>
                </div>
            @endforeach

            <div class="flex flex-col gap-1 p-4 sm:flex-row sm:gap-6">
                <dt class="w-48 shrink-0 text-sm font-semibold text-brand-800">Status verifikasi</dt>
                <dd class="text-sm">
                    @if ($school?->isVerified())
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-emerald-700">Terverifikasi</span>
                    @else
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-amber-700">Belum terverifikasi</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
@endsection