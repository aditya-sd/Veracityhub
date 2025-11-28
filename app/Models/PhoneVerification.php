<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PhoneVerification extends Model
{
    protected $fillable = [
        'phone_number',
        'status',          // 'pending' | 'verified'
        'attempts',
        'meta',            // JSON data you append on complete
        'verified_at',
        'last_request_ip',
        'twilio_sid',      // optional: if your repo returns a SID/identifier
        'expires_at',      // optional: if you want expiry windows
    ];

    protected $casts = [
        'meta' => 'array',
        'verified_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

}
