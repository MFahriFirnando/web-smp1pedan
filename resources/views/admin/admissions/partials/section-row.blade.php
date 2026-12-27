{{--
One SPMB section row (PRD §10.2 typed payloads).

Props:
- index: int
- sectionType: string (current value)
- heading: string
- text: string
- enabled: bool
- sectionTypes: array<string, string>
--}}
@php($rowId = 'spmb-sections-'.$index)

<div data-spmb-section class="flex flex-wrap items-start gap-3 rounded-lg border border-sand-200 bg-sand-50 p-3">
    <div class="min-w-40">
        <label for="{{ $rowId }}-type" class="sr-only">Tipe bagian</label>
        <select id="{{ $rowId }}-type" name="sections[{{ $index }}][section_type]"
            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
            required>
            <option value="">— Pilih tipe —</option>
            @foreach ($sectionTypes as $value => $label)
                <option value="{{ $value }}" @selected($sectionType === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="min-w-40 flex-1">
        <label for="{{ $rowId }}-heading" class="sr-only">Judul bagian</label>
        <input type="text" id="{{ $rowId }}-heading" name="sections[{{ $index }}][heading]"
            value="{{ old('sections.'.$index.'.heading', $heading) }}" maxlength="150"
            placeholder="Judul bagian"
            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
    </div>

    <div class="min-w-40 flex-[2]">
        <label for="{{ $rowId }}-text" class="sr-only">Isi bagian</label>
        <input type="text" id="{{ $rowId }}-text" name="sections[{{ $index }}][text]"
            value="{{ old('sections.'.$index.'.text', $text) }}" maxlength="2000"
            placeholder="Isi bagian (maks. 2000 karakter)"
            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
    </div>

    <div class="flex items-center gap-2 pt-2">
        <input type="hidden" name="sections[{{ $index }}][enabled]" value="0">
        <input type="checkbox" id="{{ $rowId }}-enabled" name="sections[{{ $index }}][enabled]" value="1"
            @checked(old('sections.'.$index.'.enabled', $enabled))
            class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
        <label for="{{ $rowId }}-enabled" class="text-xs text-slate-600">Tampil</label>
    </div>
</div>