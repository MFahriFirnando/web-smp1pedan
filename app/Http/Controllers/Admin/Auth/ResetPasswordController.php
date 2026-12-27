<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * Password reset flow (PRD §12.1): rate-limited (throttle:password-reset)
 * and token-based. Reset tokens are never written to the audit trail.
 * The same generic confirmation is shown whether or not the email is
 * registered, so the form does not leak account existence.
 */
class ResetPasswordController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.password.request');
    }

    public function sendLink(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user !== null) {
            $token = Password::createToken($user);

            $link = route('admin.password.reset', ['token' => $token]);

            // Simple transactional email; swap the mailer for the school's
            // approved provider in production (PRD §13.2).
            Mail::to($user->email)->send(new PasswordResetMail($link));

            $auditLogger->log('auth.password_reset_requested', $user);
        }

        return back()->with('success', 'Jika email terdaftar, tautan reset kata sandi telah dikirim.');
    }

    public function reset(Request $request, string $token): View
    {
        return view('admin.auth.password.reset', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function update(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $status = Password::reset(
            $request->validate([
                'token' => ['required', 'string'],
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:10', 'confirmed'],
            ], [
                'password.min' => 'Kata sandi minimal :min karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]),
            function (User $user) use ($request, $auditLogger) {
                $user->forceFill([
                    'password' => $request->input('password'),
                ])->save();

                // The account whose password was reset is the actor of this
                // security-relevant change; no admin session exists yet
                // during a token-based reset (PRD §12.3).
                $auditLogger->log('auth.password_reset', $user, [], $user);
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('admin.login')
                ->with('success', 'Kata sandi berhasil diubah. Silakan masuk.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
