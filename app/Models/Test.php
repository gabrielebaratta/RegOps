<?php

namespace App\Models;

use App\Http\Controllers\ProjectController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Test extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'result', //bho
        'active',
        'type',
        'requirement_id', //bho
        'pull_request_id',
        'file_path',
        'progressive_id',
        'version_id',
        'testing',
        'approved'
    ];

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }

    public function version(): BelongsTotarget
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

    public function getIsActive()
    {
        return $this->active;
    }

    public function getTesting()
    {
        if (is_null($this->attributes['testing']))
            return 'null';
        return ProjectController::getItemFromProgressive($this->version()->project(), $this->getFormattedProgressiveIdAttribute(), $this->attributes['testing']);
    }


/*    public function getApproved()
    {
        if($this->attributes['approved'])
            return __('Approved');
        else
            return __("Not Approved");
    }

    public function getActive()
    {
        if($this->attributes['active'])
            return __('Active');
        else
            return __("Not Active");
    }*/

}
