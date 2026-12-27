@extends('layouts.admin')

@section('title', 'Kegiatan')

@section('content')
    {{-- Activity list (PRD §7.3): filter by status, search by title. --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.content.activities.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            <label for="q" class="sr-only">Cari kegiatan</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari judul…"
                class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">

            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.content.activities.create') }}"
            class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            + Kegiatan Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-sand-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Waktu Kegiatan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Penulis</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($activities as $activity)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.content.activities.edit', $activity) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $activity->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $activity->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $activity->event_start_at?->translatedFormat('d M Y H:i') ?? '—' }}
                        </td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$activity->status" /></td>
                        <td class="px-4 py-3 text-slate-600">{{ $activity->author?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.content.activities.edit', $activity) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada kegiatan. Buat kegiatan pertama Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $activities->links() }}</div>
@endsection