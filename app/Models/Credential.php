<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credential extends Model
{
    protected $fillable = ['service_id', 'client_id', 'client_secret', 'redirect_url', 'auth_type'];

    protected $casts = [
        'client_id' => 'encrypted',
        'client_secret' => 'encrypted',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function endpoints()
    {
        return $this->hasMany(Endpoint::class);
    }
}
