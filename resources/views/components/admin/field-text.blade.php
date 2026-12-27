{{--
Reusable text input field (PRD §11.6: visible labels, accessible errors).

Props:
- name: string
- label: string
- value?: string|null
- type?: string (default 'text')
- required?: bool
- hint?: string|null
--}}
@props([
    'name',
    'label',
    'value' => null,
    'type' => 'text',
    'required' => false,
    'hint' => null,
])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">
        {{ $label }}
        @if ($required)<span class="text-rose-600" aria-hidden="true">*</span>@endif
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @required($required)
        aria-describedby="{{ $name }}-hint{{ $errors->has($name) ? ' '.$name.'-error' : '' }}"
        {{ $attributes->merge(['class' => 'w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500']) }}>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>