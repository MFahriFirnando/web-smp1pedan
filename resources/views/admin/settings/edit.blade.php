@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    {{-- Site, SEO, and global settings (PRD §8.7). Values are placeholders
         until the school verifies them (PRD §2.4). --}}

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $group => $fields)
            <div class="rounded-xl border border-sand-200 bg-white p-6">
                <h2 class="mb-4 font-semibold capitalize text-brand-900">
                    @switch($group)
                        @case('general') Umum @break
                        @case('seo') SEO @break
                        @case('contact') Kontak @break
                        @case('social') Media Sosial @break
                        @default {{ str($group)->headline() }}
                    @endswitch
                </h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($fields as $key => $label)
                        <div>
                            <label for="settings-{{ $key }}" class="mb-1 block text-sm font-medium text-slate-700">
                                {{ $label }}
                            </label>

                            <input type="text" id="settings-{{ $key }}"
                                name="settings[{{ $key }}]"
                                value="{{ old('settings.'.$key, $settings->get($key)?->value) }}"
                                class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                                @if ($settings->get($key) === null && old('settings.'.$key) === null)
                                    placeholder="Belum diisi — data placeholder"
                                @endif>

                            @if ($settings->get($key) === null && old('settings.'.$key) === null)
                                <p class="mt-1 text-xs text-slate-400">
                                    Placeholder — mohon diganti dengan data resmi sekolah.
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Pengaturan
            </button>
            <a href="{{ route('admin.dashboard') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
                Kembali ke Dasbor
            </a>
        </div>
    </form>
@endsection