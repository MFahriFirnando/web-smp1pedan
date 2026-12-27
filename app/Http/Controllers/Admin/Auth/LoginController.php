<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Admin sign-in (PRD §12.1): a dedicated admin guard, host-only session
 * cookie, and rate limiting (throttle:admin-login). No public
 * self-registration — accounts are provisioned by a Super Administrator.
 */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Constant-ish comparison for missing users: same generic message
        // so the form does not leak which emails are registered (PRD §12.1).
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            // Fire the auth event so the audit listener records the failure
            // (PRD §12.3). Never log passwords or tokens.
            event(new Failed('admin', $user ?? new User($credentials), $credentials));

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak cocok.',
            ]);
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini dinonaktifkan. Hubungi Super Administrator.']);
        }

        // MFA challenge for accounts with multi-factor authentication (PRD §12.1).
        if ($user->mfa_enabled) {
            $request->session()->put('mfa.user_id', $user->getKey());

            return redirect()->route('admin.mfa.challenge');
        }

        // The Login event fired by login() is audited by the LogLogin
        // listener (PRD §12.3), so no duplicate entry is written here.
        Auth::guard('admin')->login($user);

        $user->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        // The Logout event fired by logout() is audited by the LogLogout
        // listener (PRD §12.3).
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah keluar.');
    }
}
