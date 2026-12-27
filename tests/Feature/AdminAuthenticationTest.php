<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

/**
 * Admin authentication (PRD §12.1): sign-in on a dedicated admin guard
 * with a generic error message, MFA challenge (TOTP or single-use
 * recovery code), sign-out, password reset, and host-aware guest
 * redirects on the admin subdomain.
 */
class AdminAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const HOST = 'admin.localhost';

    public function test_login_screen_is_rendered_for_guests(): void
    {
        $this->get('http://'.self::HOST.'/login')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('Masuk', false);
    }

    public function test_admin_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'administrator@smpn1.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'administrator@smpn1.test',
            'password' => 'PasswordSandi1!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user, 'admin');
        $this->assertNotNull($user->fresh()->last_login_at);

        // The Login event listener writes exactly one audit entry — no
        // duplicate from the controller (PRD §12.3).
        $this->assertSame(1, AuditLog::query()->where('action', 'auth.login')->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.login',
            'actor_id' => $user->getKey(),
        ]);
    }

    public function test_invalid_credentials_are_rejected_with_a_generic_message(): void
    {
        User::factory()->create([
            'email' => 'ada@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'ada@sekolah.test',
            'password' => 'PasswordSalah1!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');

        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login.failed']);
    }

    public function test_unknown_email_gets_the_same_generic_error(): void
    {
        $this->post('http://'.self::HOST.'/login', [
            'email' => 'takditerdaftar@sekolah.test',
            'password' => 'PasswordSandi1!',
        ])->assertSessionHasErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ]);

        $this->assertGuest('admin');

        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login.failed']);
    }

    public function test_disabled_account_cannot_sign_in(): void
    {
        User::factory()->disabled()->create([
            'email' => 'nonaktif@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'nonaktif@sekolah.test',
            'password' => 'PasswordSandi1!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_mfa_account_is_redirected_to_the_challenge(): void
    {
        $user = User::factory()->withMfa()->create([
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ])
            ->assertRedirect(route('admin.mfa.challenge'))
            ->assertSessionHas('mfa.user_id', $user->getKey());

        $this->assertGuest('admin');
    }

    public function test_mfa_account_can_sign_in_with_a_totp_code(): void
    {
        $user = User::factory()->withMfa()->create([
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $code = (new TotpService)->codeAt(
            $user->mfa_secret,
            intdiv(time(), TotpService::PERIOD_SECONDS)
        );

        $this->post('http://'.self::HOST.'/mfa', ['code' => $code])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user, 'admin');
    }

    public function test_mfa_account_can_sign_in_with_a_recovery_code(): void
    {
        $user = User::factory()->withMfa()->create([
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/mfa', ['code' => 'AAAA1111'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user, 'admin');

        // Single-use recovery code (PRD §12.1): the consumed hash is
        // removed; only the second one remains.
        $this->assertSame([hash('sha256', 'BBBB2222')], $user->fresh()->mfa_recovery_codes);
    }

    public function test_mfa_rejects_an_invalid_code(): void
    {
        $user = User::factory()->withMfa()->create([
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        $this->post('http://'.self::HOST.'/login', [
            'email' => 'mfa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ]);

        // A code far outside the ±1 time-step window can never validate.
        $code = (new TotpService)->codeAt(
            $user->mfa_secret,
            intdiv(time(), TotpService::PERIOD_SECONDS) + 100
        );

        $this->post('http://'.self::HOST.'/mfa', ['code' => $code])
            ->assertSessionHasErrors('code');

        $this->assertGuest('admin');
    }

    public function test_admin_can_sign_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'admin');

        $this->post('http://'.self::HOST.'/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.logout',
            'actor_id' => $user->getKey(),
        ]);
    }

    public function test_unauthenticated_admin_requests_redirect_to_the_login_screen(): void
    {
        $this->get('http://'.self::HOST.'/dashboard')
            ->assertRedirect(route('admin.login'));

        $this->get('http://'.self::HOST.'/content/news')
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admins_skip_the_sign_in_screens(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');

        $this->get('http://'.self::HOST.'/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_password_reset_link_is_emailed_for_registered_accounts(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'lupa@sekolah.test']);

        $this->post('http://'.self::HOST.'/lupa-kata-sandi', ['email' => 'lupa@sekolah.test'])
            ->assertSessionHas('success');

        Mail::assertSent(fn (PasswordResetMail $mail) => $mail->hasTo($user->email));
    }

    public function test_password_reset_shows_a_generic_confirmation_for_unknown_emails(): void
    {
        Mail::fake();

        $this->post('http://'.self::HOST.'/lupa-kata-sandi', ['email' => 'takditerdaftar@sekolah.test'])
            ->assertSessionHas('success');

        Mail::assertNothingSent();
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'lupa@sekolah.test']);

        $this->post('http://'.self::HOST.'/reset-kata-sandi', [
            'token' => Password::createToken($user),
            'email' => 'lupa@sekolah.test',
            'password' => 'KataSandiBaru1!',
            'password_confirmation' => 'KataSandiBaru1!',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('KataSandiBaru1!', $user->fresh()->password));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auth.password_reset',
            'actor_id' => $user->getKey(),
        ]);
    }

    public function test_password_reset_rejects_a_short_password(): void
    {
        $user = User::factory()->create(['email' => 'lupa@sekolah.test']);

        $this->post('http://'.self::HOST.'/reset-kata-sandi', [
            'token' => Password::createToken($user),
            'email' => 'lupa@sekolah.test',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }
}
