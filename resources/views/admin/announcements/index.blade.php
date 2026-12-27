@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.content.announcements.index') }}" class="flex flex-wrap items-center gap-2">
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

            <label for="q" class="sr-only">Cari pengumuman</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari judul…"
                class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">

            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.content.announcements.create') }}"
            class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            + Pengumuman Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-sand-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Prioritas</th>
                    <th class="px-4 py-3">Berlaku</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($announcements as $announcement)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.content.announcements.edit', $announcement) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $announcement->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $announcement->priority->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $announcement->effective_at?->translatedFormat('d M Y') ?? '—' }}
                            @if ($announcement->expires_at)
                                – {{ $announcement->expires_at->translatedFormat('d M Y') }}
                            @endif
                        </td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$announcement->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.content.announcements.edit', $announcement) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            Belum ada pengumuman. Buat pengumuman pertama Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $announcements->links() }}</div>
@endsection