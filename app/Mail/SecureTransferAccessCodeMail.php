<?php

namespace App\Mail;

use App\Models\SecureTransfer;
use App\Models\SecureTransferRecipient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SecureTransferAccessCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SecureTransfer $transfer,
        public SecureTransferRecipient $recipient,
        public string $accessCode
    ) {}

    public function build()
    {
        return $this->subject('Your secure file access code')
            ->view('emails.secure_transfer_access_code')
            ->with([
                'accessCode' => $this->accessCode,
                'filename' => $this->transfer->original_filename,
                'recipientEmail' => $this->recipient->recipient_email,
                'expiresAt' => $this->recipient->access_code_expires_at?->format('Y/m/d H:i:s'),
            ]);
    }
}
