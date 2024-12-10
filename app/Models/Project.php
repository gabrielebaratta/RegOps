<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Project extends Model
{

    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];

    public function system(): HasMany
    {
        return $this->hasMany(System::class); // Un Progetto ha molti System
    }
    public function git(): HasMany
    {
        return $this->hasMany(Git::class); // Un Progetto ha molti Git
    }

    public function pullRequest(): HasMany
    {
        return $this->hasMany(PullRequest::class);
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

    public function softwareSystem(): HasMany
    {
        return $this->hasMany(SoftwareSystem::class);
    }
    public function requirement(): HasManyThrough
    {
        return $this->hasManyThrough(Requirement::class, Version::class);
    }

    public function test(): HasManyThrough
    {
        return $this->hasManyThrough(Test::class, Version::class);
    }

    public function hazard(): HasManyThrough
    {
        return $this->hasManyThrough(Hazard::class, Version::class);
    }
}
