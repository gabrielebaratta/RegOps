<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class System extends Model
{
    public function project(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Project::class); // Un System appartiene a un Progetto
    }

    public function programmingLanguages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProgrammingLanguage::class);
    }

    public function developmentSoftware(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DevelopmentSoftware::class);
    }
}
