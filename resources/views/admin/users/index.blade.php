@extends('layouts.admin')

@section('title', 'Pengguna & Peran')

@section('content')
    {{-- User & role management (PRD §4.4): accounts are provisioned here —
         no public self-registration. Each person uses an individual account. --}}

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                class="select"
                onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="disabled" @selected(request('status') === 'disabled')>Nonaktif</option>
            </select>

            <label for="q" class="sr-only">Cari pengguna</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email…"
                class="select">

            <button type="submit" class="btn btn-primary btn-sm">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.users.create') }}"
            class="btn btn-primary">
            + Akun Baru
        </a>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">MFA</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Login Terakhir</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($users as $user)
                    <tr class="hover:bg-sand-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $user) }}"
                                class="font-medium text-brand-800 hover:underline">
                                {{ $user->name }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            @if ($user->roles->isNotEmpty())
                                {{ $user->roles->pluck('name')->implode(', ') }}
                            @else
                                <span class="italic text-slate-400">Tanpa peran</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($user->mfa_enabled)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-neutral">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($user->status === 'active')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $user->last_login_at?->translatedFormat('d M Y H:i') ?? 'Belum pernah' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}"
                                class="text-brand-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                            Belum ada akun administrator.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection