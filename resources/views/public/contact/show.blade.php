@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
    <x-public.page-header
        title="Kontak Kami"
        description="Hubungi SMP Negeri 1 Pedan. Hanya data minimal yang dibutuhkan yang dikumpulkan."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-2">
            {{-- Contact details: only verified data as fact (PRD §2.4) --}}
            <div>
                <h2 class="text-lg font-bold text-brand-900">Informasi Kontak</h2>
                <dl class="mt-4 space-y-4 text-sm">
                    <div>
                        <dt class="font-semibold text-slate-700">Alamat</dt>
                        <dd class="mt-1 text-slate-600">
                            {{ $school?->address ?: 'Alamat resmi belum diverifikasi.' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Telepon</dt>
                        <dd class="mt-1 text-slate-600">
                            {{ $school?->phone ?: 'Telepon resmi belum diverifikasi.' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Email</dt>
                        <dd class="mt-1 text-slate-600">
                            {{ $school?->email ?: 'Email resmi belum diverifikasi.' }}
                        </dd>
                    </div>
                </dl>

                <p class="mt-6 rounded-lg bg-sand-100 p-4 text-xs text-slate-500">
                    Privasi: pesan Anda dikirim ke kotak masuk resmi sekolah dan tidak dipublikasikan.
                    Lihat <a href="{{ route('pages.privacy') }}" class="text-brand-600 underline">Kebijakan Privasi</a>.
                </p>
            </div>

            {{-- Contact form (PRD §6.11): rate-limited, spam-protected --}}
            <div>
                <h2 class="text-lg font-bold text-brand-900">Kirim Pesan</h2>

                @if (session('success'))
                    <p class="mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
                            Nama lengkap <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')
                            <p id="name-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-slate-700">
                            Email <span class="text-rose-600">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subject" class="mb-1 block text-sm font-medium text-slate-700">Subjek</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="150"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    </div>

                    <div>
                        <label for="message" class="mb-1 block text-sm font-medium text-slate-700">
                            Pesan <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="message" name="message" rows="5" required maxlength="3000"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                            @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                        @error('message')
                            <p id="message-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Honeypot field: hidden from humans, caught by bots --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit"
                        class="rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-700">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection