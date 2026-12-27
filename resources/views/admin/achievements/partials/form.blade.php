{{-- Achievement form fields (PRD §6.6): structured records. --}}
@php($achievement = $achievement ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="title" label="Judul prestasi" required
        :value="$achievement?->title" hint="5–150 karakter." />

    <x-admin.field-text name="slug" label="Slug (opsional)"
        :value="$achievement?->slug"
        hint="Kosongkan untuk membuat otomatis dari judul." />

    <x-admin.field-text name="recipient" label="Penerima / tim" :value="$achievement?->recipient"
        hint="Identitas personal minimal (PRD §12.6)." />

    <x-admin.field-select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')"
        :value="$achievement?->category_id" placeholder="— Pilih kategori —" />

    <x-admin.field-text name="event_name" label="Nama kompetisi / acara" :value="$achievement?->event_name" />

    <x-admin.field-text name="organizer" label="Penyelenggara" :value="$achievement?->organizer" />

    <x-admin.field-select name="level" label="Tingkat" required
        :options="collect(\App\Enums\AchievementLevel::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])"
        :value="$achievement?->level?->value" />

    <x-admin.field-text name="award_rank" label="Juara / perolehan" :value="$achievement?->award_rank"
        hint="Label harus akurat; partisipasi bukan penghargaan (PRD §6.6)." />

    <x-admin.field-text name="achieved_on" label="Tanggal perolehan" type="date"
        :value="$achievement?->achieved_on?->format('Y-m-d')" />

    <x-admin.field-text name="year" label="Tahun" type="number" :value="$achievement?->year"
        hint="Contoh: 2026." />

    <x-admin.field-select name="evidence_media_id" label="Bukti prestasi (media)" :options="$media->pluck('name', 'id')"
        :value="$achievement?->evidence_media_id" placeholder="— Tanpa bukti —" />

    <x-admin.field-select name="related_activity_id" label="Kegiatan terkait" :options="$activities->pluck('title', 'id')"
        :value="$achievement?->related_activity_id" placeholder="— Tidak ada —" />

    <x-admin.field-select name="related_program_id" label="Program terkait" :options="$programs->pluck('title', 'id')"
        :value="$achievement?->related_program_id" placeholder="— Tidak ada —" />

    <x-admin.field-select name="verification_status" label="Status verifikasi" required
        :options="['unverified' => 'Belum terverifikasi', 'verified' => 'Terverifikasi']"
        :value="$achievement?->verification_status ?? 'unverified'"
        hint="Data belum terverifikasi ditandai di situs publik (PRD §2.4)." />

    <div class="flex items-center gap-2">
        <input type="checkbox" id="is_featured" name="is_featured" value="1"
            @checked(old('is_featured', $achievement?->is_featured))
            class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
        <label for="is_featured" class="text-sm text-slate-700">Tampilkan di beranda</label>
    </div>

    <div class="lg:col-span-2">
        <x-admin.field-textarea name="description" label="Deskripsi" rows="5"
            :value="$achievement?->description" />
    </div>

    <x-admin.field-text name="scheduled_for" label="Waktu tayang terjadwal (opsional)" type="datetime-local"
        :value="$achievement?->scheduled_for?->format('Y-m-d\TH:i')"
        hint="Zona Asia/Jakarta." />

    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$achievement?->seo_title" />

    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)" :value="$achievement?->seo_description" />
</div>