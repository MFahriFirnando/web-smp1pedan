@extends('layouts.admin')

@section('title', 'Dasbor Admin')

@section('content')
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-brand-800 p-8 text-white">
        <x-public.ornaments class="opacity-60" />
        <div class="relative">
            <p class="text-2xl font-extrabold">Halo, {{ auth('admin')->user()?->name }}</p>
            <p class="mt-1 text-brand-100">Apa yang mau diperbarui hari ini?</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('admin.content.activities.index') }}" class="btn btn-accent">Kelola kegiatan</a>
                <a href="{{ route('admin.content.news.index') }}" class="btn btn-quiet">Kelola berita</a>
                <a href="{{ route('admin.content.admissions.edit') }}" class="btn btn-quiet">Kelola SPMB</a>
            </div>
        </div>
    </div>

    {{-- Dashboard (PRD §8.2): counts by type/status, recent content,
         scheduled items, unread contact messages. --}}

    {{-- Content counts by status --}}
    <section aria-labelledby="ringkasan-konten">
        <h2 id="ringkasan-konten" class="sr-only">Ringkasan konten</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            @foreach ($counts as $label => $data)
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-slate-500">{{ $label }}</h3>
                    <p class="mt-1 text-2xl font-display font-medium text-brand-900">{{ $data['total'] }}</p>
                    <dl class="mt-2 space-y-0.5 text-xs text-slate-500">
                        <div class="flex justify-between"><dt>Terbit</dt><dd class="font-medium text-emerald-600">{{ $data['published'] }}</dd></div>
                        <div class="flex justify-between"><dt>Draf</dt><dd>{{ $data['drafts'] }}</dd></div>
                        <div class="flex justify-between"><dt>Ditinjau</dt><dd>{{ $data['in_review'] }}</dd></div>
                        <div class="flex justify-between"><dt>Terjadwal</dt><dd>{{ $data['scheduled'] }}</dd></div>
                    </dl>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Quick stats --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-3" aria-label="Statistik singkat">
        <div class="card p-4">
            <p class="text-sm text-slate-500">Media terunggah</p>
            <p class="mt-1 text-2xl font-display font-medium text-brand-900">{{ $mediaCount }}</p>
        </div>
        <div class="card p-4">
            <p class="text-sm text-slate-500">Pesan kontak belum dibaca</p>
            <p class="mt-1 text-2xl font-display font-medium {{ $newMessages > 0 ? 'text-amber-600' : 'text-brand-900' }}">{{ $newMessages }}</p>
        </div>
        <div class="card p-4">
            <p class="text-sm text-slate-500">Konten terjadwal</p>
            <p class="mt-1 text-2xl font-display font-medium text-brand-900">{{ $upcomingScheduled->count() }}</p>
        </div>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Recent content --}}
        <section class="card p-5" aria-labelledby="konten-terbaru">
            <h2 id="konten-terbaru" class="font-semibold text-brand-900">Kegiatan Terbaru Diubah</h2>
            <ul class="mt-3 divide-y divide-sand-100 text-sm">
                @forelse ($recentContent as $activity)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div class="min-w-0">
                            <a href="{{ route('admin.content.activities.edit', $activity) }}"
                                class="block truncate font-medium text-brand-800 hover:underline">
                                {{ $activity->title }}
                            </a>
                            <p class="text-xs text-slate-400">
                                Diperbarui {{ $activity->updated_at?->diffForHumans() }}
                                @if ($activity->author) · oleh {{ $activity->author->name }} @endif
                            </p>
                        </div>
                        <x-admin.status-badge :status="$activity->status" />
                    </li>
                @empty
                    <li class="py-4 text-slate-500">Belum ada kegiatan.</li>
                @endforelse
            </ul>
        </section>

        {{-- Upcoming scheduled publications --}}
        <section class="card p-5" aria-labelledby="jadwal-mendatang">
            <h2 id="jadwal-mendatang" class="font-semibold text-brand-900">Jadwal Publikasi Mendatang</h2>
            <ul class="mt-3 divide-y divide-sand-100 text-sm">
                @forelse ($upcomingScheduled as $item)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-brand-800">{{ $item->title }}</p>
                            <p class="text-xs text-slate-400">
                                {{ class_basename($item) }} ·
                                {{ $item->scheduled_for?->translatedFormat('d M Y H:i') }} WIB
                            </p>
                        </div>
                        <x-admin.status-badge :status="$item->status" />
                    </li>
                @empty
                    <li class="py-4 text-slate-500">Tidak ada konten terjadwal.</li>
                @endforelse
            </ul>
            <p class="mt-3 text-xs text-slate-400">
                Konten terjadwal diterbitkan otomatis oleh scheduler (Asia/Jakarta).
            </p>
        </section>
    </div>
@endsection