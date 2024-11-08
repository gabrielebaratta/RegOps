<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Test extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'result',
        'active',
        'type',
        'requirement_id',
        'pull_request_id',
        'file_path',
        'progressive_id',
        'version_id'
    ];

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(Version::class);
    }
    public function pullRequest(): BelongsTo
    {
        return $this->belongsTo(PullRequest::class);
    }

    public function getFormattedProgressiveIdAttribute()
    {
        return 'TEST-' . $this->attributes['progressive_id'];
    }

}
