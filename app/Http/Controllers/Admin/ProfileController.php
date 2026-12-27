<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Personal account & MFA management (PRD §12.1): each person uses an
 * individual account with their own credentials; shared credentials are
 * prohibited. MFA is enforced for privileged roles and recommended for
 * all CMS accounts.
 */
class ProfileController extends Controller
{
    public function __construct(private readonly TotpService $totp) {}

    public function edit(Request $request): View
    {
        $user = $request->user('admin');

        return view('admin.profile.edit', [
            'user' => $user,
            'mfaEnabled' => $user->mfa_enabled,
        ]);
    }

    public function update(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user('admin');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:10', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Kata sandi baru minimal :min karakter.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $hasCurrent = ! empty($validated['current_password'])
                && Hash::check($validated['current_password'], $user->password);

            if (! $hasCurrent) {
                return back()
                    ->withErrors(['current_password' => 'Kata sandi saat ini tidak benar.'])
                    ->withInput();
            }

            $user->password = $validated['password'];
        }

        $user->save();

        $auditLogger->log('account.profile_updated', $user);

        return back()->with('success', 'Profil Anda diperbarui.');
    }

    /**
     * Toggle MFA enrollment (PRD §12.1). Enabling generates a secret and
     * shows the user the otpauth URI plus recovery codes once.
     */
    public function toggleMfa(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user('admin');

        $user->mfa_enabled = ! $user->mfa_enabled;

        if ($user->mfa_enabled && empty($user->mfa_secret)) {
            $user->mfa_secret = $this->totp->generateSecret();

            $recoveryCodes = $this->totp->generateRecoveryCodes();

            $user->mfa_recovery_codes = array_map(
                fn (string $code) => $this->totp->hashRecoveryCode($code),
                $recoveryCodes,
            );

            $auditLogger->log('account.mfa_enrolled', $user);

            return back()->with(
                'success',
                'MFA diaktifkan. Simpan kode pemulihan berikut (masing-masing hanya dipakai sekali): '.implode(', ', $recoveryCodes)
            );
        }

        if (! $user->mfa_enabled) {
            $user->mfa_secret = null;
            $user->mfa_recovery_codes = null;

            $auditLogger->log('account.mfa_disabled', $user);
        }

        $user->save();

        return back()->with('success', 'Pengaturan MFA diperbarui.');
    }
}
