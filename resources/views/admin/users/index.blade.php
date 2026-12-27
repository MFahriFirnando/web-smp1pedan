@extends('layouts.admin')

@section('title', 'Pengguna & Peran')

@section('content')
    {{-- User & role management (PRD §4.4): accounts are provisioned here —
         no public self-registration. Each person uses an individual account. --}}

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="disabled" @selected(request('status') === 'disabled')>Nonaktif</option>
            </select>

            <label for="q" class="sr-only">Cari pengguna</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email…"
                class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">

            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.users.create') }}"
            class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            + Akun Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-sand-200 bg-white">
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
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs text-emerald-700">Aktif</span>
                            @else
                                <span class="rounded-full bg-sand-100 px-2 py-0.5 text-xs text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($user->status === 'active')
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs text-emerald-700">Aktif</span>
                            @else
                                <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs text-rose-700">Nonaktif</span>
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