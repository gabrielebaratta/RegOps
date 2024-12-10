<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Git extends Model
{
    protected $fillable = [
        'platform',
        'access_token',
        'address',
        'external_id',
        'project_id'
    ];
}
