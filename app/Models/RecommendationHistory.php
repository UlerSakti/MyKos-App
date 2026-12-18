<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendationHistory extends Model
{
    protected $fillable = [
        'user_id',
        'session_title',
        'weights_snapshot',
        'results_snapshot',
    ];

    protected $casts = [
        'weights_snapshot' => 'array',
        'results_snapshot' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
