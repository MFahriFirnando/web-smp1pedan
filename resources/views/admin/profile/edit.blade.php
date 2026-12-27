@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
    {{-- Personal account & MFA management (PRD §12.1): individual account,
         own credentials; shared credentials prohibited. --}}

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Profile fields --}}
        <div class="rounded-xl border border-sand-200 bg-white p-6">
            <h2 class="mb-4 font-semibold text-brand-900">Informasi Akun</h2>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-admin.field-text name="name" label="Nama lengkap" required :value="$user->name" />

                <x-admin.field-text name="email" label="Email" type="email" required :value="$user->email" />

                <x-admin.field-text name="current_password" label="Kata sandi saat ini" type="password"
                    hint="Wajib diisi jika ingin mengganti kata sandi." />

                <x-admin.field-text name="password" label="Kata sandi baru" type="password"
                    hint="Kosongkan jika tidak ingin mengubah. Minimal 10 karakter." />

                <x-admin.field-text name="password_confirmation" label="Konfirmasi kata sandi baru" type="password" />

                <button type="submit"
                    class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Simpan Profil
                </button>
            </form>
        </div>

        {{-- MFA settings (PRD §12.1) --}}
        <div class="space-y-6">
            <div class="rounded-xl border border-sand-200 bg-white p-6">
                <h2 class="mb-1 font-semibold text-brand-900">Autentikasi Multi-Faktor (MFA)</h2>
                <p class="mb-4 text-sm text-slate-600">
                    MFA disarankan untuk semua akun CMS dan diwajibkan untuk peran istimewa (PRD §12.1).
                    Kode dari aplikasi autentikator (TOTP) atau kode pemulihan sekali pakai.
                </p>

                <div class="mb-4 flex items-center gap-2">
                    <span class="text-sm font-medium text-slate-700">Status:</span>
                    @if ($mfaEnabled)
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                            Aktif
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.profile.mfa') }}">
                    @csrf

                    <button type="submit"
                        class="rounded-md border border-brand-600 px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">
                        {{ $mfaEnabled ? 'Nonaktifkan MFA' : 'Aktifkan MFA' }}
                    </button>
                </form>

                @if ($mfaEnabled)
                    <p class="mt-3 text-xs text-slate-400">
                        Menonaktifkan MFA akan menghapus rahasia dan kode pemulihan akun ini.
                        Simpan kode pemulihan Anda di tempat aman.
                    </p>
                @endif
            </div>

            {{-- Session info --}}
            <div class="rounded-xl border border-sand-200 bg-white p-6">
                <h2 class="mb-3 font-semibold text-brand-900">Sesi & Keamanan</h2>

                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Login terakhir</dt>
                        <dd class="text-slate-700">{{ $user->last_login_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Peran</dt>
                        <dd class="text-slate-700">
                            {{ $user->roles->isNotEmpty() ? $user->roles->pluck('name')->implode(', ') : '—' }}
                        </dd>
                    </div>
                </dl>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="rounded-md border border-sand-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-sand-100">
                        Keluar dari CMS
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection