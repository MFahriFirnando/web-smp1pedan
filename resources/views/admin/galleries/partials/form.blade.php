{{-- Gallery form fields (PRD §6.9, §8.3): album with ordered media items. --}}
@php
    $gallery = $gallery ?? null;
    // Existing items pre-fill the editor; a blank row is always appended.
    $existingItems = $gallery?->items->map(fn ($item) => [
        'media_id' => $item->media_id,
        'caption' => $item->caption,
    ])->values()->all() ?? [];
    $existingItems[] = ['media_id' => null, 'caption' => null];
@endphp

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul album" required
        :value="$gallery?->title" hint="3–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$gallery?->slug"
        hint="Kosongkan untuk membuat otomatis dari judul." />

    <x-admin.field-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')"
        :value="$gallery?->category_id" placeholder="— Pilih kategori —" />

    <x-admin.field-text name="event_date" label="Tanggal acara" type="date"
        :value="$gallery?->event_date?->format('Y-m-d')" />

    <x-admin.field-select name="cover_media_id" label="Gambar sampul" :options="$media->pluck('name', 'id')"
        :value="$gallery?->cover_media_id" placeholder="— Pilih dari pustaka media —"
        hint="Sampul album di daftar galeri." />

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$gallery?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="description" label="Deskripsi album" rows="4"
            :value="$gallery?->description" hint="Maksimum 2000 karakter." />
    </div>

    {{-- Ordered media items (PRD §6.9): each row = media_id + caption --}}
    <div class="lg:col-span-2">
        <p class="mb-2 block text-sm font-medium text-slate-700">Media dalam album <span class="text-rose-600" aria-hidden="true">*</span></p>

        <div id="gallery-items" class="space-y-3">
            @foreach ($existingItems as $index => $item)
                <div class="flex flex-wrap items-start gap-3 rounded-lg border border-sand-200 bg-sand-50 p-3"
                    data-gallery-item>
                    <div class="min-w-48 flex-1">
                        <label for="items-{{ $index }}-media" class="sr-only">Media baris {{ $index + 1 }}</label>
                        <select id="items-{{ $index }}-media" name="items[{{ $index }}][media_id]"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                            @required($index < count($existingItems) - 1)>
                            <option value="">— Pilih media —</option>
                            @foreach ($media as $option)
                                <option value="{{ $option->id }}" @selected((int) $item['media_id'] === $option->id)>
                                    {{ $option->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-48 flex-1">
                        <label for="items-{{ $index }}-caption" class="sr-only">Keterangan baris {{ $index + 1 }}</label>
                        <input type="text" id="items-{{ $index }}-caption" name="items[{{ $index }}][caption]"
                            value="{{ old('items.'.$index.'.caption', $item['caption']) }}" maxlength="255"
                            placeholder="Keterangan (opsional)"
                            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    </div>
                    <button type="button" data-remove-item
                        class="rounded-md p-2 text-slate-400 hover:bg-sand-200 hover:text-slate-600"
                        aria-label="Hapus baris media">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button" id="add-gallery-item"
            class="mt-3 rounded-md border border-brand-600 px-4 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">
            + Tambah media ke album
        </button>

        <p class="mt-2 text-xs text-slate-400">
            Urutan baris = urutan tampilan di album publik. Keterangan (caption) muncul di bawah setiap gambar.
        </p>
    </div>

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$gallery?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$gallery?->seo_description"
        hint="Maksimum 500 karakter." />
</div>

{{-- Small progressive-enhancement script for the item repeater. --}}
<script>
    document.getElementById('add-gallery-item')?.addEventListener('click', () => {
        const container = document.getElementById('gallery-items');
        const index = container.querySelectorAll('[data-gallery-item]').length;
        const row = container.querySelector('[data-gallery-item]').cloneNode(true);

        row.querySelectorAll('select, input').forEach((field) => {
            const match = field.id.match(/items-(\d+)-/);
            const next = match ? Number(match[1]) + index : index;
            field.id = field.id.replace(/items-\d+-/, `items-${next}-`);
            field.name = field.name.replace(/items\[\d+\]/, `items[${next}]`);
            field.value = '';
        });

        container.appendChild(row);
    });

    document.getElementById('gallery-items')?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-item]');
        if (button) {
            button.closest('[data-gallery-item]').remove();
        }
    });
</script>