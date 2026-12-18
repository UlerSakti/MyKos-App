<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCriterion extends Model
{
    protected $fillable = ['criterion_id', 'label', 'value'];

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}
