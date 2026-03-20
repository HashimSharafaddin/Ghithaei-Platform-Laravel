<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'age',
        'weight',
        'height',
        'bmi',
        'disease_type',
        'disease_stage',
        'diagnosis_date',
        'activity_level',
        'food_preferences',
        'allergies',
        'medications',
        'target_sugar_min',
        'target_sugar_max',
        'target_pressure_systolic_min',
        'target_pressure_systolic_max',
        'target_pressure_diastolic_min',
        'target_pressure_diastolic_max',
    ];

    protected $casts = [
        'diagnosis_date' => 'date',
        'food_preferences' => 'array',
        'allergies' => 'array',
        'medications' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

