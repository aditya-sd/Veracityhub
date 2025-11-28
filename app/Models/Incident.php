<?php

// app/Models/Incident.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = ['service_id','severity','state','summary','latest_note','opened_at','resolved_at'];
    protected $casts = ['opened_at'=>'datetime','resolved_at'=>'datetime'];

    public function service() { return $this->belongsTo(Service::class); }
}
