<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecureTransferRecipient extends Model
{
    protected $fillable = [
        'transfer_id',
        'recipient_email',
        'token',
        'access_code_hash',
        'access_code_sent_at',
        'access_code_expires_at',
        'verified_at',
        'expires_at',
        'downloaded',
        'downloaded_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'access_code_sent_at' => 'datetime',
        'access_code_expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'downloaded_at' => 'datetime',
        'downloaded' => 'boolean',
    ];

    public function transfer()
    {
        return $this->belongsTo(SecureTransfer::class, 'transfer_id');
    }
}
