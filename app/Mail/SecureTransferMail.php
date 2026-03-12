<?php

namespace App\Mail;

use App\Models\SecureTransfer;
use App\Models\SecureTransferRecipient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SecureTransferMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SecureTransfer $transfer,
        public SecureTransferRecipient $recipient,
        public string $downloadUrl,
    ) {}

    public function build()
    {
        return $this->subject('You have a secure file transfer')
            ->view('emails.secure_transfer')
            ->with([
                'recipientEmail' => $this->recipient->recipient_email,
                'downloadUrl' => $this->downloadUrl,
                'filename' => $this->transfer->original_filename,
                'expiresAt' => $this->recipient->expires_at->format('Y/m/d H:i:s'),
                'senderName' => $this->transfer->sender->name,
                'senderMessage' => $this->transfer->message,
            ]);
    }
}
