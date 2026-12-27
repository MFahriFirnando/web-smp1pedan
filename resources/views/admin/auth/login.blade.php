@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    {{-- Admin sign-in (PRD §12.1): dedicated guard, rate-limited. --}}
    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="email" maxlength="255"
                class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-1 flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-slate-700">Kata sandi</label>
                <a href="{{ route('admin.password.request') }}" class="text-xs text-brand-600 hover:underline">
                    Lupa kata sandi?
                </a>
            </div>
            <input type="password" id="password" name="password" required
                autocomplete="current-password"
                class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p id="password-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
            Masuk
        </button>
    </form>
@endsection