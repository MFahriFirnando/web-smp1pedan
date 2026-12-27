@extends('layouts.auth')

@section('title', 'Reset Kata Sandi')

@section('content')
    {{-- Password reset form (PRD §12.1): token from email; min 10 chars. --}}
    <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                autocomplete="email" maxlength="255"
                class="input"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Kata sandi baru</label>
            <input type="password" id="password" name="password" required
                autocomplete="new-password" minlength="10"
                class="input"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p id="password-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">
                Konfirmasi kata sandi baru
            </label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                autocomplete="new-password" minlength="10"
                class="input">
        </div>

        <button type="submit"
            class="btn btn-primary w-full">
            Ubah Kata Sandi
        </button>

        <a href="{{ route('admin.login') }}" class="block text-center text-sm text-brand-600 hover:underline">
            ← Kembali ke halaman masuk
        </a>
    </form>
@endsection