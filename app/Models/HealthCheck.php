<?php

// app/Models/HealthCheck.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthCheck extends Model
{
    protected $fillable = ['service_endpoint_id','status','response_ms','http_code','error','checked_at'];
    protected $casts = ['checked_at' => 'datetime'];
}
