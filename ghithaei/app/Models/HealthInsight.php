<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthInsight extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'insight_type',
        'message',
        'value',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

