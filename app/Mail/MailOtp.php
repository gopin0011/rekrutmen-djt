<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PermissionOtp;

class MailOtp extends Mailable
{
    use Queueable, SerializesModels;
 
    /**
     * Create a new message instance.
     */
    public function __construct(
        public $otp,
    ) {}
 
    /**
     * Get the message content definition.
     */
    public function build()
    {
        return $this->view('pages.permission.otp')
                ->with([
                    'otp' => $this->otp,
                ])
                ->subject('Kode Akses OTP Anda')
                ->cc('gopin.ipin@gmail.com');
    }
}
