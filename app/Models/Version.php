<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Version extends Model
{
    protected $fillable = [
        'name',
        'project_id'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function test(): HasMany
    {
        return $this->hasMany(Test::class);
    }
    public function requirement(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Requirement::class);
    }
    public function hazard(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Hazard::class);
    }

    public function system(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(System::class);
    }

    public function pullRequest(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PullRequest::class);
    }

}
