<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecureTransfer extends Model
{
    protected $fillable = [
        'sender_id',
        'original_filename',
        'stored_filename',
        'message',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipients()
    {
        return $this->hasMany(SecureTransferRecipient::class, 'transfer_id');
    }
}
