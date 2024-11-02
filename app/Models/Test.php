<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Test extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'result',
        'requirement_id'
    ];

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }
}
