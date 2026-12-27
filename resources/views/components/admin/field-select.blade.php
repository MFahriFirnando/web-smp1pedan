{{--
Reusable select field.

Props:
- name: string
- label: string
- options: iterable<string, string>|array<int, array{value: string, label: string}>
- value?: string|null (selected value)
- required?: bool
- placeholder?: string|null
- hint?: string|null
--}}
@props([
    'name',
    'label',
    'options',
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'hint' => null,
])

@php
    // Normalise to [value => label] pairs.
    $pairs = [];
    foreach ($options as $key => $option) {
        if (is_array($option)) {
            $pairs[$option['value']] = $option['label'];
        } else {
            $pairs[$key] = $option;
        }
    }
    $selected = old($name, $value);
@endphp

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">
        {{ $label }}
        @if ($required)<span class="text-rose-600" aria-hidden="true">*</span>@endif
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        aria-describedby="{{ $name }}-hint{{ $errors->has($name) ? ' '.$name.'-error' : '' }}"
        {{ $attributes->merge(['class' => 'w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500']) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($pairs as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>