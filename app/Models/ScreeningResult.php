<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreeningResult extends Model
{
    protected $fillable = [
        'user_id',
        'academic',
        'economy',
        'environment',
        'total_score',
        'percentage',
        'risk_level'
    ];
}