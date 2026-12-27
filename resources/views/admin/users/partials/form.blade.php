{{-- Shared user form fields (PRD §4.4). --}}
@php($user = $user ?? null)

<div class="grid gap-5 lg:grid-cols-2">
    <x-admin.field-text name="name" label="Nama lengkap" required
        :value="$user?->name" hint="Nama asli pemegang akun — bukan akun bersama (PRD §12.1)." />

    <x-admin.field-text name="email" label="Email" type="email" required
        :value="$user?->email" />

    <x-admin.field-text name="password" label="Kata sandi" type="password"
        :required="$user === null"
        hint="Minimal 10 karakter." />

    <x-admin.field-text name="password_confirmation" label="Konfirmasi kata sandi" type="password"
        :required="$user === null" />

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status akun</label>
        <select id="status" name="status"
            class="w-full rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="active" @selected(old('status', $user?->status ?? 'active') === 'active')>Aktif</option>
            <option value="disabled" @selected(old('status', $user?->status ?? 'active') === 'disabled')>Nonaktif</option>
        </select>
        <p class="mt-1 text-xs text-slate-400">
            Menonaktifkan akun mempertahankan jejak audit (PRD §12.3).
        </p>
    </div>

    <div class="flex items-center gap-2 pt-6">
        <input type="hidden" name="mfa_enabled" value="0">
        <input type="checkbox" id="mfa_enabled" name="mfa_enabled" value="1"
            @checked(old('mfa_enabled', $user?->mfa_enabled))
            class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
        <label for="mfa_enabled" class="text-sm text-slate-700">Wajibkan MFA (disarankan)</label>
    </div>

    {{-- Roles (PRD §4.2, §4.3) --}}
    <div class="lg:col-span-2">
        <p class="mb-2 block text-sm font-medium text-slate-700">
            Peran <span class="text-rose-600" aria-hidden="true">*</span>
        </p>

        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($roles as $role)
                <label class="flex cursor-pointer items-start gap-2 rounded-lg border border-sand-200 p-3 hover:bg-sand-50">
                    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                        @checked(in_array($role->id, old('roles', $user?->roles->pluck('id')->all() ?? [])))
                        class="mt-0.5 rounded border-sand-300 text-brand-600 focus:ring-brand-500">
                    <span>
                        <span class="block text-sm font-medium text-brand-900">{{ $role->name }}</span>
                        @if ($role->description)
                            <span class="mt-0.5 block text-xs text-slate-500">{{ $role->description }}</span>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>
    </div>
</div>