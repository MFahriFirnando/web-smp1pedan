@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
    {{-- Password reset request (PRD §12.1): rate-limited; the same generic
         confirmation is shown whether or not the email is registered. --}}
    <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
        @csrf

        <p class="text-sm text-slate-600">
            Masukkan email akun administrator Anda. Jika terdaftar, tautan reset akan dikirim
            (berlaku 60 menit).
        </p>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="email" maxlength="255"
                class="input"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="btn btn-primary w-full">
            Kirim Tautan Reset
        </button>

        <a href="{{ route('admin.login') }}" class="block text-center text-sm text-brand-600 hover:underline">
            ← Kembali ke halaman masuk
        </a>
    </form>
@endsection