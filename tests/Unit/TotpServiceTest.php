<?php

namespace Tests\Unit;

use App\Services\TotpService;
use PHPUnit\Framework\TestCase;

/**
 * TOTP service (PRD §12.1): RFC 6238-style time-based codes with a
 * small drift window, plus hashed single-use recovery codes. Known
 * answers use the RFC secret "12345678901234567890" (Base32-encoded
 * below), truncated to the service's 6 digits.
 */
class TotpServiceTest extends TestCase
{
    private TotpService $totp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->totp = new TotpService;
    }

    public function test_generated_secret_is_valid_base32(): void
    {
        $secret = $this->totp->generateSecret();

        // 20 bytes = 160 bits = exactly 32 Base32 characters.
        $this->assertMatchesRegularExpression('/^[A-Z2-7]{32}$/', $secret);
    }

    public function test_code_at_is_six_digits_and_deterministic(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $step = 34_567_890;

        $first = $this->totp->codeAt($secret, $step);
        $second = $this->totp->codeAt($secret, $step);

        $this->assertSame($first, $second);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $first);
    }

    public function test_code_at_matches_rfc6238_known_answers(): void
    {
        // Base32("12345678901234567890") — the RFC 6238 test secret.
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        // RFC 6238 SHA-1 vectors (8 digits) truncated to 6 digits.
        $vectors = [
            1 => '287082',          // T = 59
            37_037_037 => '050471', // T = 1111111111
            41_152_263 => '005924', // T = 1234567890
            66_666_666 => '279037', // T = 2000000000
            666_666_666 => '353130', // T = 20000000000
        ];

        foreach ($vectors as $step => $expected) {
            $this->assertSame($expected, $this->totp->codeAt($secret, $step));
        }
    }

    public function test_verify_accepts_current_and_adjacent_window_codes(): void
    {
        $secret = $this->totp->generateSecret();
        $now = 1_700_000_000;
        $step = intdiv($now, TotpService::PERIOD_SECONDS);

        $this->assertTrue($this->totp->verify($secret, $this->totp->codeAt($secret, $step), $now));
        $this->assertTrue($this->totp->verify($secret, $this->totp->codeAt($secret, $step - 1), $now));
        $this->assertTrue($this->totp->verify($secret, $this->totp->codeAt($secret, $step + 1), $now));

        // Outside the ±1 time-step window.
        $this->assertFalse($this->totp->verify($secret, $this->totp->codeAt($secret, $step + 2), $now));
    }

    public function test_verify_rejects_malformed_codes(): void
    {
        $secret = $this->totp->generateSecret();

        foreach (['', '12345', '1234567', 'abcdef', '12a456'] as $code) {
            $this->assertFalse($this->totp->verify($secret, $code), "Code rejected: '{$code}'");
        }
    }

    public function test_otpauth_uri_contains_the_required_parts(): void
    {
        $uri = $this->totp->otpauthUri('JBSWY3DPEHPK3PXP', 'budi@smpn1.test', 'SMP Negeri 1 Pedan');

        $this->assertStringStartsWith('otpauth://totp/', $uri);
        $this->assertStringContainsString('secret=JBSWY3DPEHPK3PXP', $uri);
        $this->assertStringContainsString('issuer=SMP%20Negeri%201%20Pedan', $uri);
        $this->assertStringContainsString('digits=6', $uri);
        $this->assertStringContainsString('period=30', $uri);
    }

    public function test_recovery_code_hashing_ignores_case_and_whitespace(): void
    {
        $this->assertSame(
            hash('sha256', 'ABC123'),
            $this->totp->hashRecoveryCode('  abc123  ')
        );
    }

    public function test_generate_recovery_codes_returns_unique_uppercase_codes(): void
    {
        $codes = $this->totp->generateRecoveryCodes(8);

        $this->assertCount(8, $codes);
        $this->assertCount(8, array_unique($codes));

        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/^[A-Z0-9]{10}$/', $code);
        }
    }
}
