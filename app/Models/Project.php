<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{

    protected $fillable = [
        'name',
        'description',
        'user_id'
    ];

    public function system(): HasMany
    {
        return $this->hasMany(System::class); // Un Progetto ha molti System
    }

    public function team(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function version(): HasMany
    {
        return $this->hasMany(Version::class);
    }
}
