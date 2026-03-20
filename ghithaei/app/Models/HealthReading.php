<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'blood_sugar',
        'systolic_pressure',
        'diastolic_pressure',
        'reading_time',
        'status',
        'sugar_status',
        'pressure_status',
    ];

    protected $casts = [
        'reading_time' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

