<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * MFA verification step (PRD §12.1): shown after a successful password
 * check for accounts with multi-factor authentication enabled. Accepts a
 * TOTP code from an authenticator app or a single-use recovery code.
 */
class MfaController extends Controller
{
    public function __construct(private readonly TotpService $totp) {}

    public function challenge(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('mfa.user_id');

        if ($userId === null || User::query()->find($userId) === null) {
            return redirect()->route('admin.login');
        }

        return view('admin.auth.mfa');
    }

    public function verify(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('mfa.user_id');

        if ($userId === null) {
            return redirect()->route('admin.login');
        }

        $user = User::query()->findOrFail($userId);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ], [
            'code.required' => 'Kode verifikasi wajib diisi.',
        ]);

        $code = trim($validated['code']);

        $valid = $this->totp->verify((string) $user->mfa_secret, $code)
            || $this->consumeRecoveryCode($user, $code);

        if (! $valid) {
            return back()
                ->withInput($request->only('code'))
                ->withErrors(['code' => 'Kode verifikasi tidak benar.']);
        }

        $request->session()->forget('mfa.user_id');

        // The Login event fired by login() is audited by the LogLogin
        // listener (PRD §12.3), so no duplicate entry is written here.
        Auth::guard('admin')->login($user);

        $user->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Single-use recovery code check (PRD §12.1 safe recovery procedures).
     * Only the hash of each code is stored; used codes are removed.
     */
    private function consumeRecoveryCode(User $user, string $code): bool
    {
        $hashed = $this->totp->hashRecoveryCode($code);

        $codes = $user->mfa_recovery_codes ?? [];

        if (! in_array($hashed, $codes, true)) {
            return false;
        }

        $codes = array_values(array_filter($codes, fn (string $c) => $c !== $hashed));

        $user->forceFill(['mfa_recovery_codes' => $codes])->save();

        return true;
    }
}
