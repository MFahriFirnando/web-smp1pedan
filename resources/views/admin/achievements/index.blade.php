@extends('layouts.admin')

@section('title', 'Prestasi')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.content.achievements.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                class="select"
                onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            <label for="level" class="sr-only">Filter tingkat</label>
            <select id="level" name="level"
                class="select"
                onchange="this.form.submit()">
                <option value="">Semua tingkat</option>
                @foreach ($levels as $level)
                    <option value="{{ $level->value }}" @selected($selectedLevel === $level->value)>
                        {{ $level->label() }}
                    </option>
                @endforeach
            </select>

            <label for="q" class="sr-only">Cari prestasi</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari judul…"
                class="select">

            <button type="submit" class="btn btn-primary btn-sm">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.content.achievements.create') }}"
            class="btn btn-primary">
            + Prestasi Baru
        </a>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tingkat</th>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3">Verifikasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($achievements as $achievement)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.content.achievements.edit', $achievement) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $achievement->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $achievement->level->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $achievement->year ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($achievement->isVerified())
                                <span class="badge badge-success">Terverifikasi</span>
                            @else
                                <span class="badge badge-warning">Belum</span>
                            @endif
                        </td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$achievement->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.content.achievements.edit', $achievement) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada prestasi. Catat prestasi pertama sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $achievements->links() }}</div>
@endsection