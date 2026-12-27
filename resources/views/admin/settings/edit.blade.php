@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    {{-- Site, SEO, and global settings (PRD §8.7). Values are placeholders
         until the school verifies them (PRD §2.4). --}}

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $group => $fields)
            <div class="card p-6">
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
                                class="input"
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
                class="btn btn-primary">
                Simpan Pengaturan
            </button>
            <a href="{{ route('admin.dashboard') }}"
                class="btn btn-secondary">
                Kembali ke Dasbor
            </a>
        </div>
    </form>
@endsection