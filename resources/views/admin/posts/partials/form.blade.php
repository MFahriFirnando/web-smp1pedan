{{-- News article form fields (PRD §8.3 News). --}}
@php($post = $post ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul berita" required
        :value="$post?->title"
        hint="5–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$post?->slug"
        hint="Kosongkan untuk membuat otomatis dari judul." />

    <x-admin.field-textarea name="summary" label="Ringkasan berita" required rows="3"
        :value="$post?->summary" hint="Maksimum 500 karakter." />

    <x-admin.field-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')"
        :value="$post?->category_id" placeholder="— Pilih kategori —" />

    <x-admin.field-select name="cover_media_id" label="Gambar sampul" :options="$media->pluck('name', 'id')"
        :value="$post?->cover_media_id" placeholder="— Tanpa sampul —" />

    <x-admin.field-text name="tags" label="Tag (pisahkan dengan koma)"
        :value="isset($post) ? $post->tags->pluck('name')->implode(', ') : null"
        hint="Tag dibuat otomatis sebagai kategori bertipe 'tag'." />

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$post?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="body" label="Isi berita" required rows="12"
            :value="$post?->body"
            hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, gambar, dan kutipan." />
    </div>

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$post?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$post?->seo_description"
        hint="Maksimum 500 karakter." />
</div>