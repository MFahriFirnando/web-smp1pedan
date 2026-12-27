@extends('layouts.admin')

@section('title', 'Navigasi & Menu')

@section('content')
    {{-- Navigation manager (PRD §8.4, §8.7): labels, order, visibility,
         internal/external destinations; max 7 top-level items. --}}

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="mb-3 font-semibold text-brand-900">Struktur Menu</h2>

            @if ($menuItems->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($menuItems as $item)
                        <li class="rounded-xl border border-sand-200 bg-white p-4">
                            <form method="POST" action="{{ route('admin.navigation.update', $item) }}" class="space-y-3">
                                @csrf
                                @method('PUT')

                                <div class="flex flex-wrap items-center gap-3">
                                    <div class="min-w-40 flex-1">
                                        <label for="label-{{ $item->id }}" class="sr-only">Label menu</label>
                                        <input type="text" id="label-{{ $item->id }}" name="label"
                                            value="{{ $item->label }}" maxlength="60" required
                                            class="w-full rounded-md border-sand-300 text-sm font-medium focus:border-brand-500 focus:ring-brand-500">
                                    </div>

                                    <div class="min-w-40 flex-[2]">
                                        <label for="url-{{ $item->id }}" class="sr-only">URL menu</label>
                                        <input type="text" id="url-{{ $item->id }}" name="url"
                                            value="{{ $item->url }}" maxlength="255" required
                                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                                            placeholder="/profil/sejarah atau https://…">
                                    </div>

                                    <div>
                                        <label for="target-{{ $item->id }}" class="sr-only">Target tautan</label>
                                        <select id="target-{{ $item->id }}" name="target"
                                            class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                            <option value="_self" @selected($item->target === '_self')>Tab yang sama</option>
                                            <option value="_blank" @selected($item->target === '_blank')>Tab baru</option>
                                        </select>
                                    </div>

                                    <div class="w-20">
                                        <label for="position-{{ $item->id }}" class="sr-only">Urutan</label>
                                        <input type="number" id="position-{{ $item->id }}" name="position"
                                            value="{{ $item->position }}" min="0"
                                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <input type="hidden" name="is_visible" value="0">
                                        <input type="checkbox" id="visible-{{ $item->id }}" name="is_visible" value="1"
                                            @checked($item->is_visible)
                                            class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
                                        <label for="visible-{{ $item->id }}" class="text-xs text-slate-600">Tampil</label>
                                    </div>

                                    <button type="submit"
                                        class="rounded-md bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">
                                        Simpan
                                    </button>
                                </div>
                            </form>

                            <form method="POST" action="{{ route('admin.navigation.destroy', $item) }}"
                                onsubmit="return confirm('Hapus item menu ini? Child menu akan ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="mt-3 rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>

                            {{-- Children (dropdown items) --}}
                            @if ($item->children->isNotEmpty())
                                <ul class="mt-3 space-y-2 border-l-2 border-sand-200 pl-4">
                                    @foreach ($item->children as $child)
                                        <li>
                                            <form method="POST" action="{{ route('admin.navigation.update', $child) }}"
                                                class="flex flex-wrap items-center gap-3">
                                                @csrf
                                                @method('PUT')

                                                <input type="hidden" name="parent_id" value="{{ $item->id }}">

                                                <div class="min-w-32 flex-1">
                                                    <label for="child-label-{{ $child->id }}" class="sr-only">Label submenu</label>
                                                    <input type="text" id="child-label-{{ $child->id }}" name="label"
                                                        value="{{ $child->label }}" maxlength="60" required
                                                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                                </div>

                                                <div class="min-w-32 flex-[2]">
                                                    <label for="child-url-{{ $child->id }}" class="sr-only">URL submenu</label>
                                                    <input type="text" id="child-url-{{ $child->id }}" name="url"
                                                        value="{{ $child->url }}" maxlength="255" required
                                                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                                </div>

                                                <div>
                                                    <label for="child-target-{{ $child->id }}" class="sr-only">Target</label>
                                                    <select id="child-target-{{ $child->id }}" name="target"
                                                        class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                                        <option value="_self" @selected($child->target === '_self')>Tab yang sama</option>
                                                        <option value="_blank" @selected($child->target === '_blank')>Tab baru</option>
                                                    </select>
                                                </div>

                                                <div class="w-16">
                                                    <label for="child-position-{{ $child->id }}" class="sr-only">Urutan</label>
                                                    <input type="number" id="child-position-{{ $child->id }}" name="position"
                                                        value="{{ $child->position }}" min="0"
                                                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                                </div>

                                                <div class="flex items-center gap-1.5">
                                                    <input type="hidden" name="is_visible" value="0">
                                                    <input type="checkbox" id="child-visible-{{ $child->id }}" name="is_visible" value="1"
                                                        @checked($child->is_visible)
                                                        class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
                                                    <label for="child-visible-{{ $child->id }}" class="text-xs text-slate-600">Tampil</label>
                                                </div>

                                                <button type="submit"
                                                    class="rounded-md border border-sand-300 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-sand-100">
                                                    Simpan
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                    Belum ada item menu. Tambahkan item pertama dari formulir di samping.
                </p>
            @endif

            <p class="mt-4 text-xs text-slate-400">
                Disarankan maksimal 7 item tingkat atas (PRD §5.3). SPMB ditampilkan sebagai tombol CTA
                terpisah di header, bukan item menu.
            </p>
        </div>

        {{-- Add new item --}}
        <div class="rounded-xl border border-sand-200 bg-white p-5">
            <h2 class="mb-4 font-semibold text-brand-900">Tambah Item Menu</h2>

            <form method="POST" action="{{ route('admin.navigation.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="new-label" class="mb-1 block text-sm font-medium text-slate-700">Label</label>
                    <input type="text" id="new-label" name="label" value="{{ old('label') }}" maxlength="60" required
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label for="new-url" class="mb-1 block text-sm font-medium text-slate-700">URL</label>
                    <input type="text" id="new-url" name="url" value="{{ old('url') }}" maxlength="255" required
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                        placeholder="/profil atau https://…">
                </div>

                <div>
                    <label for="new-parent" class="mb-1 block text-sm font-medium text-slate-700">Induk (opsional)</label>
                    <select id="new-parent" name="parent_id"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        <option value="">— Item tingkat atas —</option>
                        @foreach ($menuItems as $option)
                            <option value="{{ $option->id }}" @selected((int) old('parent_id') === $option->id)>
                                {{ $option->label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="new-target" class="mb-1 block text-sm font-medium text-slate-700">Target tautan</label>
                    <select id="new-target" name="target"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        <option value="_self" @selected(old('target') === '_self')>Tab yang sama</option>
                        <option value="_blank" @selected(old('target') === '_blank')>Tab baru</option>
                    </select>
                </div>

                <div>
                    <label for="new-position" class="mb-1 block text-sm font-medium text-slate-700">Urutan</label>
                    <input type="number" id="new-position" name="position" value="{{ old('position', 0) }}" min="0"
                        class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_visible" value="0">
                    <input type="checkbox" id="new-visible" name="is_visible" value="1"
                        @checked(old('is_visible', true))
                        class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
                    <label for="new-visible" class="text-sm text-slate-700">Tampilkan di menu</label>
                </div>

                <button type="submit"
                    class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Tambah Item
                </button>
            </form>
        </div>
    </div>
@endsection