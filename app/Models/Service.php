<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'logo'];

    public function credentials()
    {
        return $this->hasMany(Credential::class);
    }
}
