<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Password reset link email (PRD §12.1). Sent when an administrator
 * requests a password reset for a registered account. The reset token
 * appears only in the link and is never written to the audit trail.
 */
class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $resetUrl) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Kata Sandi CMS',
        );
    }

    public function content(): Content
    {
        return new Content(
            text: "Anda menerima permintaan reset kata sandi untuk akun CMS SMP Negeri 1 Pedan.\n\n".
                'Buka tautan berikut untuk membuat kata sandi baru (berlaku 60 menit):'."\n\n".
                $this->resetUrl."\n\n".
                'Jika Anda tidak meminta reset ini, abaikan email ini.',
        );
    }
}
