<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevelopmentSoftware extends Model
{
    public function system(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(System::class);
    }
}
