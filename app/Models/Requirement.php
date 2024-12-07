<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Requirement extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'active',
        'type',
        'pull_request_id',
        'file_path',
        'progressive_id',
        'version_id',
        'software_system_id'
    ];
    public function test(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function hazard(): HasMany
    {
        return $this->hasMany(Hazard::class);
    }

    public function pullRequestMaster(): HasMany
    {
        return $this->hasMany(PullRequest::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }

        public function softwareSystem(): BelongsTo
    {
        return $this->belongsTo(SoftwareSystem::class);
    }

    public function pullRequest(): BelongsTo
    {
        return $this->belongsTo(PullRequest::class);
    }

    public function getFormattedProgressiveIdAttribute()
    {
        return 'SWR-' . $this->attributes['progressive_id'];
    }

}
