<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignPhase extends Model
{
    protected $fillable = [
        'title',
        'description',
        'review_method',
        'estimated_completion_date'
    ];
    public function system(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(System::class);
    }
}
