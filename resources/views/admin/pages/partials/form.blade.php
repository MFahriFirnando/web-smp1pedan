{{-- Page form fields (PRD §8.3 Pages): structured pages, controlled types. --}}
@php($page = $page ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul halaman" required
        :value="$page?->title" hint="3–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$page?->slug"
        hint="Huruf kecil, angka, dan tanda hubung. Kosongkan untuk membuat otomatis." />

    <x-admin.field-select name="page_type" label="Tipe halaman" required
        :options="collect($types)->mapWithKeys(fn ($case) => [$case->value => $case->label()])"
        :value="$page?->page_type?->value"
        hint="Tipe menentukan bagaimana halaman ditampilkan di situs publik." />

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$page?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="body" label="Isi halaman" rows="12"
            :value="$page?->body"
            hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, gambar, dan kutipan." />
    </div>

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$page?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$page?->seo_description"
        hint="Maksimum 500 karakter." />
</div>