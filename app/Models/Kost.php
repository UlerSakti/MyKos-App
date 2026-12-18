<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $fillable = [
        'name',
        'gender_type',
        'address',
        'distance_km',
        'monthly_price',
        'facilities',
        'contact_phone',
        'image',
    ];

    public function assessments()
    {
        return $this->hasMany(KostAssessment::class);
    }

    public function criteria()
    {
        return $this->belongsToMany(Criterion::class, 'kost_assessments')
            ->withPivot('raw_value')
            ->withTimestamps();
    }
}
