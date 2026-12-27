@extends('layouts.admin')

@section('title', 'Pustaka Media')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Upload form (PRD §8.6): validated extension, MIME type, size. --}}
        <div class="rounded-xl border border-sand-200 bg-white p-5">
            <h2 class="mb-4 font-semibold text-brand-900">Unggah Media</h2>

            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="file" class="mb-1 block text-sm font-medium text-slate-700">
                        Berkas <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <input type="file" id="file" name="file" required accept="image/*"
                        class="w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-brand-700"
                        @error('file') aria-invalid="true" aria-describedby="file-error" @enderror>
                    @error('file')
                        <p id="file-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-slate-400">JPG, PNG, atau WebP. Maks. 5 MB.</p>
                </div>

                <div>
                    <label for="alt_text" class="mb-1 block text-sm font-medium text-slate-700">Teks alternatif</label>
                    <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text') }}" maxlength="255"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                        placeholder="Deskripsi gambar untuk aksesibilitas">
                </div>

                <div>
                    <label for="caption" class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                    <input type="text" id="caption" name="caption" value="{{ old('caption') }}" maxlength="255"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label for="credit" class="mb-1 block text-sm font-medium text-slate-700">Kredit / sumber</label>
                    <input type="text" id="credit" name="credit" value="{{ old('credit') }}" maxlength="150"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label for="visibility" class="mb-1 block text-sm font-medium text-slate-700">Visibilitas</label>
                    <select id="visibility" name="visibility"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @foreach ($visibilities as $visibility)
                            <option value="{{ $visibility->value }}" @selected(old('visibility') === $visibility->value)>
                                {{ $visibility->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="collection" class="mb-1 block text-sm font-medium text-slate-700">Koleksi</label>
                    <input type="text" id="collection" name="collection" value="{{ old('collection', 'uploads') }}"
                        maxlength="100"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                        placeholder="mis. kegiatan-2026">
                </div>

                <button type="submit"
                    class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Unggah
                </button>
            </form>
        </div>

        {{-- Media grid --}}
        <div class="lg:col-span-2">
            <form method="GET" action="{{ route('admin.media.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
                <label for="visibility" class="sr-only">Filter visibilitas</label>
                <select id="visibility" name="visibility"
                    class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                    onchange="this.form.submit()">
                    <option value="">Semua visibilitas</option>
                    @foreach ($visibilities as $visibility)
                        <option value="{{ $visibility->value }}" @selected($selectedVisibility === $visibility->value)>
                            {{ $visibility->label() }}
                        </option>
                    @endforeach
                </select>

                <label for="q" class="sr-only">Cari media</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama berkas…"
                    class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">

                <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Filter
                </button>
            </form>

            @if ($media->isNotEmpty())
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                    @foreach ($media as $item)
                        <div class="overflow-hidden rounded-xl border border-sand-200 bg-white">
                            @if (str_starts_with($item->mime_type, 'image/'))
                                <img src="{{ $item->url() }}" alt="{{ $item->alt_text ?: $item->name }}"
                                    class="aspect-square w-full object-cover" loading="lazy">
                            @else
                                <div class="flex aspect-square w-full items-center justify-center bg-brand-50 text-brand-300">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path d="M14 2v6h6" />
                                    </svg>
                                </div>
                            @endif

                            <div class="p-3">
                                <p class="truncate text-sm font-medium text-brand-900" title="{{ $item->name }}">{{ $item->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ number_format($item->size / 1024, 0) }} KB ·
                                    {{ $item->width }}×{{ $item->height }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $item->visibility->label() }}
                                    @if ($item->uploader) · {{ $item->uploader->name }} @endif
                                </p>

                                {{-- Inline metadata edit (PRD §8.6) --}}
                                <form method="POST" action="{{ route('admin.media.update', $item) }}" class="mt-2 space-y-2">
                                    @csrf
                                    @method('PUT')

                                    <label for="alt-{{ $item->id }}" class="sr-only">Teks alternatif</label>
                                    <input type="text" id="alt-{{ $item->id }}" name="alt_text"
                                        value="{{ $item->alt_text }}" maxlength="255" placeholder="Teks alternatif"
                                        class="w-full rounded-md border-sand-300 text-xs focus:border-brand-500 focus:ring-brand-500">

                                    <label for="visibility-{{ $item->id }}" class="sr-only">Visibilitas</label>
                                    <select id="visibility-{{ $item->id }}" name="visibility"
                                        class="w-full rounded-md border-sand-300 text-xs focus:border-brand-500 focus:ring-brand-500">
                                        @foreach ($visibilities as $visibility)
                                            <option value="{{ $visibility->value }}" @selected($item->visibility === $visibility)>
                                                {{ $visibility->label() }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit"
                                        class="w-full rounded-md border border-sand-300 px-2 py-1.5 text-xs font-medium text-slate-600 hover:bg-sand-100">
                                        Simpan detail
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.media.destroy', $item) }}"
                                    onsubmit="return confirm('Hapus media ini dari pustaka? Konten yang sudah memakainya tetap aman.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="mt-1 w-full rounded-md px-2 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">{{ $media->links() }}</div>
            @else
                <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                    Belum ada media. Unggah gambar pertama dari formulir di samping.
                </p>
            @endif
        </div>
    </div>
@endsection