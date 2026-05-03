<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $kode;
    public $nama_user;
    public $role;
    public $user_email;

    public function __construct($kode, $nama_user, $role, $user_email)
    {
        $this->kode = $kode;
        $this->nama_user = $nama_user;
        $this->role = $role;
        $this->user_email = $user_email;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password - Hotel Management System',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}