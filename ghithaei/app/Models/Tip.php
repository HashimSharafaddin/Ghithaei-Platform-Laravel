<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tip extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'disease_type',
        'min_age',
        'max_age',
        'min_sugar',
        'max_sugar',
        'min_pressure_systolic',
        'max_pressure_systolic',
        'min_pressure_diastolic',
        'max_pressure_diastolic',
    ];
}

