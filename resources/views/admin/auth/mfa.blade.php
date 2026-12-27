@extends('layouts.auth')

@section('title', 'Verifikasi MFA')

@section('content')
    {{-- MFA challenge (PRD §12.1): TOTP code or single-use recovery code. --}}
    <form method="POST" action="{{ route('admin.mfa.verify') }}" class="space-y-4">
        @csrf

        <p class="text-sm text-slate-600">
            Masukkan kode dari aplikasi autentikator Anda, atau gunakan kode pemulihan
            (masing-masing hanya dipakai sekali).
        </p>

        <div>
            <label for="code" class="mb-1 block text-sm font-medium text-slate-700">Kode verifikasi</label>
            <input type="text" id="code" name="code" value="{{ old('code') }}" required autofocus
                inputmode="text" autocomplete="one-time-code" maxlength="20"
                placeholder="123456 atau kode pemulihan"
                class="w-full rounded-md border-sand-300 text-center font-mono text-lg tracking-widest focus:border-brand-500 focus:ring-brand-500"
                @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
            @error('code')
                <p id="code-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
            Verifikasi & Masuk
        </button>
    </form>
@endsection