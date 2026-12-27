<?php

namespace Database\Factories;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Admin account factory (PRD §4.4, §10.1): accounts are provisioned by a
 * Super Administrator; there is no public self-registration.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'status' => 'active',
            'mfa_enabled' => false,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /** Disabled CMS account (PRD §12.1). */
    public function disabled(): static
    {
        return $this->state(fn () => ['status' => 'disabled']);
    }

    /**
     * Account with MFA already enrolled (PRD §12.1). Deterministic
     * recovery codes ("AAAA1111", "BBBB2222") let tests exercise the
     * recovery flow; only their hashes are stored, matching
     * MfaController::consumeRecoveryCode() and TotpService::hashRecoveryCode().
     */
    public function withMfa(string $secret = 'JBSWY3DPEHPK3PXP'): static
    {
        $totp = new TotpService;

        return $this->state(fn () => [
            'mfa_enabled' => true,
            'mfa_secret' => $secret,
            'mfa_recovery_codes' => array_map(
                fn (string $code) => $totp->hashRecoveryCode($code),
                ['AAAA1111', 'BBBB2222'],
            ),
        ]);
    }
}
