<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endpoint extends Model
{
    protected $fillable = ['credential_id', 'name', 'url', 'method', 'payload_sample'];

    protected $casts = [
        'payload_sample' => 'array',
    ];

    public function credential()
    {
        return $this->belongsTo(Credential::class);
    }
}
