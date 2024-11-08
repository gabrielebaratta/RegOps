<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PullRequest extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'requirement_id',
        'project_id',
        'external_id',
        'version_id'
    ];

    public function requirementMaster(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }

    public function test(): HasMany
    {
        return $this->hasMany(Test::class); // Un Progetto ha molti System
    }

    public function hazard(): HasMany
    {
        return $this->hasMany(Hazard::class); // Un Progetto ha molti System
    }

    public function requirement(): HasMany
    {
        return $this->hasMany(System::class); // Un Progetto ha molti System
    }
}
