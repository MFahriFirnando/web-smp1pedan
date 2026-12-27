{{-- Announcement form fields (PRD §6.8, §8.3). --}}
@php($announcement = $announcement ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul pengumuman" required
        :value="$announcement?->title" hint="5–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$announcement?->slug"
        hint="Kosongkan untuk membuat otomatis dari judul." />

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="body" label="Isi pengumuman" required rows="8"
            :value="$announcement?->body"
            hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, dan kutipan." />
    </div>

    <x-admin.field-select name="priority" label="Prioritas" required
        :options="collect(\App\Enums\AnnouncementPriority::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])"
        :value="$announcement?->priority?->value" />

    <x-admin.field-text name="audience" label="Sasaran (opsional)"
        :value="$announcement?->audience"
        hint="Contoh: Seluruh peserta didik, Orang tua/wali." />

    <x-admin.field-text name="effective_at" label="Mulai berlaku (opsional)" type="datetime-local"
        :value="$announcement?->effective_at?->format('Y-m-d\TH:i')"
        hint="Pengumuman tidak tampil sebelum tanggal ini." />

    <x-admin.field-text name="expires_at" label="Berlaku sampai (opsional)" type="datetime-local"
        :value="$announcement?->expires_at?->format('Y-m-d\TH:i')"
        hint="Setelah tanggal ini, pengumuman otomatis pindah ke arsip (PUB-008)." />

    <x-admin.field-select name="attachment_media_id" label="Lampiran (opsional)" :options="$media->pluck('name', 'id')"
        :value="$announcement?->attachment_media_id" placeholder="— Tanpa lampiran —" />

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$announcement?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$announcement?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$announcement?->seo_description"
        hint="Maksimum 500 karakter." />
</div>