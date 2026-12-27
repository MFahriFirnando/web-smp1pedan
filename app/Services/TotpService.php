<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Time-based One-Time Password (RFC 6238) for admin MFA (PRD §12.1).
 *
 * MFA is enforced for Super Administrators and all roles with
 * user-management, security, or global-settings access; it is strongly
 * recommended for every CMS account. Secrets are stored server-side and
 * never logged (PRD §12.3).
 */
class TotpService
{
    public const DIGITS = 6;

    public const PERIOD_SECONDS = 30;

    /** Accept codes from adjacent time steps to tolerate clock drift. */
    public const WINDOW_STEPS = 1;

    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new Base32-encoded secret (160 bits of entropy).
     */
    public function generateSecret(int $byteLength = 20): string
    {
        return $this->base32Encode(random_bytes($byteLength));
    }

    /**
     * otpauth:// URI for authenticator-app enrollment (QR or manual).
     */
    public function otpauthUri(string $secret, string $accountName, string $issuer): string
    {
        return sprintf(
            'otpauth://totp/%s?secret=%s&issuer=%s&algorithm=SHA1&digits=%d&period=%d',
            rawurlencode($issuer).':'.rawurlencode($accountName),
            $secret,
            rawurlencode($issuer),
            self::DIGITS,
            self::PERIOD_SECONDS,
        );
    }

    /**
     * Verify a submitted code against the secret, allowing a small window
     * around the current time step. Comparison is timing-safe.
     */
    public function verify(string $secret, string $code, ?int $timestamp = null): bool
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';

        if (! preg_match('/^\d{'.self::DIGITS.'}$/', $code)) {
            return false;
        }

        $timestamp ??= time();
        $step = intdiv($timestamp, self::PERIOD_SECONDS);

        for ($offset = -self::WINDOW_STEPS; $offset <= self::WINDOW_STEPS; $offset++) {
            if (hash_equals($this->codeAt($secret, $step + $offset), $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compute the OTP for a given time step (RFC 6238, SHA-1, 6 digits).
     */
    public function codeAt(string $secret, int $step): string
    {
        $digest = hash_hmac('sha1', pack('N*', 0, $step), $this->base32Decode($secret), true);

        $offset = ord($digest[strlen($digest) - 1]) & 0x0F;

        $binary = (
            ((ord($digest[$offset]) & 0x7F) << 24) |
            ((ord($digest[$offset + 1]) & 0xFF) << 16) |
            ((ord($digest[$offset + 2]) & 0xFF) << 8) |
            (ord($digest[$offset + 3]) & 0xFF)
        );

        return str_pad((string) ($binary % 10 ** self::DIGITS), self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Generate single-use recovery codes (PRD §12.1: safe recovery
     * procedures for MFA). Codes are returned once; only their hashes are
     * stored (PRD §12.3: never log MFA secrets).
     *
     * @return array<int, string>
     */
    public function generateRecoveryCodes(int $count = 8): array
    {
        return array_map(
            fn () => strtoupper(Str::random(10)),
            range(1, $count),
        );
    }

    public function hashRecoveryCode(string $code): string
    {
        return hash('sha256', strtoupper(trim($code)));
    }

    private function base32Encode(string $bytes): string
    {
        $binary = '';

        foreach (str_split($bytes) as $byte) {
            $binary .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
        }

        $binary = str_pad($binary, (int) (ceil(strlen($binary) / 5) * 5), '0', STR_PAD_RIGHT);

        $encoded = '';

        foreach (str_split($binary, 5) as $chunk) {
            $encoded .= self::BASE32_ALPHABET[bindec($chunk)];
        }

        return $encoded;
    }

    private function base32Decode(string $base32): string
    {
        $base32 = strtoupper(rtrim($base32, '='));

        $binary = '';

        for ($i = 0, $length = strlen($base32); $i < $length; $i++) {
            $index = strpos(self::BASE32_ALPHABET, $base32[$i]);

            if ($index === false) {
                throw new \InvalidArgumentException('Karakter Base32 tidak valid pada secret MFA.');
            }

            $binary .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }

        $bytes = '';

        foreach (str_split($binary, 8) as $byte) {
            if (strlen($byte) < 8) {
                break;
            }

            $bytes .= chr(bindec($byte));
        }

        return $bytes;
    }
}
