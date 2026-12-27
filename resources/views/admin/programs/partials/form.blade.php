{{-- Program form fields (PRD §6.5): objective, audience, schedule, outcomes, phase. --}}
@php($program = $program ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul program" required
        :value="$program?->title" hint="5–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$program?->slug"
        hint="Kosongkan untuk membuat otomatis dari judul." />

    <x-admin.field-select name="phase" label="Fase program" required
        :options="collect(\App\Enums\ProgramPhase::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])"
        :value="$program?->phase?->value"
        hint="Fase pelaksanaan terpisah dari status editorial (PRD §6.5)." />

    <x-admin.field-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')"
        :value="$program?->category_id" placeholder="— Pilih kategori —" />

    <x-admin.field-text name="audience" label="Peserta sasaran" :value="$program?->audience"
        hint="Contoh: Seluruh peserta didik kelas VII." />

    <x-admin.field-text name="schedule" label="Jadwal / periode" :value="$program?->schedule"
        hint="Contoh: Setiap minggu, semester ganjil." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="summary" label="Ringkasan program" rows="3"
            :value="$program?->summary" hint="Maksimum 500 karakter; muncul di daftar program." />
    </div>

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="description" label="Deskripsi lengkap" rows="6"
            :value="$program?->description"
            hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, gambar, dan kutipan." />
    </div>

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="objective" label="Tujuan" rows="4"
            :value="$program?->objective" hint="Apa yang ingin dicapai program ini." />
    </div>

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="outcomes" label="Hasil / bukti" rows="4"
            :value="$program?->outcomes" hint="Hasil yang terukur atau bukti pelaksanaan (PRD §6.5)." />
    </div>

    <x-admin.field-select name="cover_media_id" label="Gambar sampul" :options="$media->pluck('name', 'id')"
        :value="$program?->cover_media_id" placeholder="— Tanpa sampul —" />

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$program?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$program?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$program?->seo_description"
        hint="Maksimum 500 karakter." />
</div>