<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hazard extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'active',
        'pull_request_id',
        'file_path',
        'progressive_id',
        'version_id',
        'requirement_id'
    ];
    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }

    public function pullRequest(): BelongsTo
    {
        return $this->belongsTo(PullRequest::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }

    public function getFormattedProgressiveIdAttribute()
    {
        return 'HAZ-' . $this->attributes['progressive_id'];
    }

}
