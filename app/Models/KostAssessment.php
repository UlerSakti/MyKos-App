<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KostAssessment extends Model
{
    protected $fillable = ['kost_id', 'criterion_id', 'raw_value'];

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}
