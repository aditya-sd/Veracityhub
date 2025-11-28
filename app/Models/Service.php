<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name','slug','group'];

    public function endpoints() { return $this->hasMany(ServiceEndpoint::class); }
    public function openIncident() { return $this->hasOne(Incident::class)->whereIn('state',['open','monitoring']); }
}
