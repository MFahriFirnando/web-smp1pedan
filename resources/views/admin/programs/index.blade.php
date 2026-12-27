@extends('layouts.admin')

@section('title', 'Program')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.content.programs.index') }}" class="flex flex-wrap items-center gap-2">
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

            <label for="phase" class="sr-only">Filter fase</label>
            <select id="phase" name="phase"
                class="select"
                onchange="this.form.submit()">
                <option value="">Semua fase</option>
                @foreach ($phases as $phase)
                    <option value="{{ $phase->value }}" @selected($selectedPhase === $phase->value)>
                        {{ $phase->label() }}
                    </option>
                @endforeach
            </select>

            <label for="q" class="sr-only">Cari program</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari judul…"
                class="select">

            <button type="submit" class="btn btn-primary btn-sm">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.content.programs.create') }}"
            class="btn btn-primary">
            + Program Baru
        </a>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Fase</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Sasaran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($programs as $program)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.content.programs.edit', $program) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $program->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $program->phase->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $program->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $program->audience ?? '—' }}</td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$program->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.content.programs.edit', $program) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada program. Rencanakan program pertama sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $programs->links() }}</div>
@endsection