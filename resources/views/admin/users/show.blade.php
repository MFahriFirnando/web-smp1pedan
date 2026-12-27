@extends('layouts.admin')

@section('title', 'Detail Akun')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-sand-200 bg-white p-6 lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-brand-900">{{ $user->name }}</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ $user->email }}</p>
                </div>

                @if ($user->status === 'active')
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">Aktif</span>
                @else
                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-700">Nonaktif</span>
                @endif
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">MFA</dt>
                    <dd class="mt-1 text-sm text-slate-700">
                        {{ $user->mfa_enabled ? 'Diaktifkan' : 'Belum diaktifkan' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Login terakhir</dt>
                    <dd class="mt-1 text-sm text-slate-700">
                        {{ $user->last_login_at?->translatedFormat('d F Y H:i') ?? 'Belum pernah masuk' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dibuat</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Diperbarui</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->updated_at?->translatedFormat('d F Y') }}</dd>
                </div>
            </dl>

            <div class="mt-6">
                <a href="{{ route('admin.users.edit', $user) }}"
                    class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                    Ubah akun
                </a>
            </div>
        </div>

        {{-- Roles & permissions (PRD §4.2, §4.3) --}}
        <aside class="rounded-xl border border-sand-200 bg-white p-5">
            <h3 class="font-semibold text-brand-900">Peran & Izin</h3>

            @if ($user->roles->isNotEmpty())
                @foreach ($user->roles as $role)
                    <div class="mt-3">
                        <p class="text-sm font-medium text-brand-800">{{ $role->name }}</p>
                        @if ($role->description)
                            <p class="text-xs text-slate-500">{{ $role->description }}</p>
                        @endif
                        @if ($role->permissions->isNotEmpty())
                            <ul class="mt-1.5 flex flex-wrap gap-1">
                                @foreach ($role->permissions as $permission)
                                    <li class="rounded-full bg-sand-100 px-2 py-0.5 text-[11px] text-slate-600">
                                        {{ $permission->key }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="mt-3 text-sm text-slate-500">
                    Akun ini belum memiliki peran.
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-brand-600 hover:underline">Atur peran →</a>
                </p>
            @endif
        </aside>
    </div>
@endsection