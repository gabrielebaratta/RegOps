<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftwareSystem extends Model
{

    protected $fillable = [
        'name',
        'description',
        'project_id',
        'color', // Aggiungi il campo color
    ];

    public function requirement(): HasMany
    {
        return $this->hasMany(Requirement::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
