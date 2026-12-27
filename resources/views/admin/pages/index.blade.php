@extends('layouts.admin')

@section('title', 'Halaman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.content.pages.index') }}" class="flex flex-wrap items-center gap-2">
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

            <label for="type" class="sr-only">Filter tipe</label>
            <select id="type" name="type"
                class="select"
                onchange="this.form.submit()">
                <option value="">Semua tipe</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected($selectedType === $type->value)>
                        {{ $type->label() }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary btn-sm">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.content.pages.create') }}"
            class="btn btn-primary">
            + Halaman Baru
        </a>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Bagian</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($pages as $page)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.content.pages.edit', $page) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $page->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $page->slug }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $page->page_type->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $page->sections_count }}</td>
                        <td class="px-4 py-3"><x-admin.status-badge :status="$page->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.content.pages.edit', $page) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada halaman. Buat halaman profil atau informasi pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pages->links() }}</div>
@endsection