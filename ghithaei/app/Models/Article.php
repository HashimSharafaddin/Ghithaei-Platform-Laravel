<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'target_disease',
        'target_age_group',
        'reading_time',
        'difficulty_level',
        'tags',
    ];

    protected $casts = [
        'tags' => 'array',
    ];
}

