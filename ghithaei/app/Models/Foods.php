<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class   Foods extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'image',
        'glycemic_index',
        'sodium_level',
        'is_allowed_diabetes',
        'is_allowed_pressure',
        'health_score',
        'sugar_impact',
        'pressure_impact',
        'recommended_for',
        'avoid_for',
    ];

    protected $casts = [
        'is_allowed_diabetes' => 'boolean',
        'is_allowed_pressure' => 'boolean',
        'health_score' => 'integer',
        'recommended_for' => 'array',
        'avoid_for' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }
}

