<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiToken extends Model
{
    protected $fillable = ['name','token','twilio_verify_sid','daily_request_limit','todays_total_requests','expires_at', 'created_at', 'updated_at'];
}
