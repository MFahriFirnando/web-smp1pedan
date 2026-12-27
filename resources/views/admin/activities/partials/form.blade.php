{{--
Activity form fields (PRD §7.3): shared by create and edit screens.
--}}
@php($activity = $activity ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul kegiatan" required
        :value="$activity?->title"
        hint="10–120 karakter. Slug dibuat otomatis dari judul jika dikosongkan." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$activity?->slug"
        hint="Huruf kecil, angka, dan tanda hubung. Kosongkan untuk membuat otomatis." />

    <x-admin.field-textarea name="summary" label="Ringkasan singkat" required rows="3"
        :value="$activity?->summary" hint="Maksimum 500 karakter; muncul di daftar dan beranda." />

    <x-admin.field-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')"
        :value="$activity?->category_id" placeholder="— Pilih kategori —" />

    <x-admin.field-text name="event_start_at" label="Waktu mulai kegiatan" type="datetime-local" required
        :value="$activity?->event_start_at?->format('Y-m-d\TH:i')"
        hint="Tanggal kegiatan berbeda dari tanggal publikasi (PRD §7.3)." />

    <x-admin.field-text name="event_end_at" label="Waktu selesai (opsional)" type="datetime-local"
        :value="$activity?->event_end_at?->format('Y-m-d\TH:i')" />

    <x-admin.field-text name="location" label="Lokasi" :value="$activity?->location" />

    <x-admin.field-text name="organizer" label="Penyelenggara" :value="$activity?->organizer" />

    <x-admin.field-select name="cover_media_id" label="Gambar sampul" :options="$media->pluck('name', 'id')"
        :value="$activity?->cover_media_id" placeholder="— Tanpa sampul —" />

    <div class="flex items-center gap-2">
        <input type="checkbox" id="is_featured" name="is_featured" value="1"
            @checked(old('is_featured', $activity?->is_featured))
            class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
        <label for="is_featured" class="text-sm text-slate-700">Tandai sebagai kegiatan unggulan</label>
    </div>

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$activity?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Isi untuk menjadwalkan publikasi (zona Asia/Jakarta)." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="body" label="Isi artikel kegiatan" required rows="12"
            :value="$activity?->body"
            hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, gambar, dan kutipan." />
    </div>

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$activity?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$activity?->seo_description"
        hint="Maksimum 500 karakter." />
</div>