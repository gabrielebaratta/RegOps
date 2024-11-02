<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Requirement extends Model
{
    public function test(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function pullRequest(): HasMany
    {
        return $this->hasMany(PullRequest::class);
    }
}
