<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    protected $fillable = [
        'name',
        'email',    
        'role',
        'responsibilities',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
