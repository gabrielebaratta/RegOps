<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class System extends Model
{
    protected $table = 'systems';

    protected $fillable = [
        'software_safety_classification',
        'measuring_function',
        'combination_with_other_products',
        'product_lifetime',
        'system_requirements',
        'avoiding_common_software_defects_based_on_selected_programming_technology',
        'configuration_management_and_version_control',
        'documentation_activities',
        'implementation_verification_activities',
        'software_system_test_activities',
        'validation_activities',
        'maintenance_activities',
        'project_id',  // Chiave esterna
    ];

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

    public function designPhase(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DesignPhase::class);
    }
}
