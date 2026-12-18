<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = ['code', 'name', 'type', 'default_weight'];

    public function subCriteria()
    {
        return $this->hasMany(SubCriterion::class);
    }

    public function assessments()
    {
        return $this->hasMany(KostAssessment::class);
    }
}
