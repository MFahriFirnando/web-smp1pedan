{{--
Reusable textarea field.

Props:
- name: string
- label: string
- value?: string|null
- rows?: int (default 6)
- required?: bool
- hint?: string|null
--}}
@props([
    'name',
    'label',
    'value' => null,
    'rows' => 6,
    'required' => false,
    'hint' => null,
])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">
        {{ $label }}
        @if ($required)<span class="text-rose-600" aria-hidden="true">*</span>@endif
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @required($required)
        aria-describedby="{{ $name }}-hint{{ $errors->has($name) ? ' '.$name.'-error' : '' }}"
        {{ $attributes->merge(['class' => 'w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500']) }}>{{ old($name, $value) }}</textarea>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>