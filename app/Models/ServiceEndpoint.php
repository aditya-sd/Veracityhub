<?php

// app/Models/ServiceEndpoint.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceEndpoint extends Model
{
    protected $fillable = [
        'service_id','name','method','url','headers','timeout_ms','retries',
        'expected_status','expect_body_contains','enabled'
    ];
    protected $casts = ['headers' => 'array', 'enabled' => 'boolean'];

    public function service() { return $this->belongsTo(Service::class); }
    public function lastCheck() { return $this->hasOne(HealthCheck::class)->latest('checked_at'); }
}
