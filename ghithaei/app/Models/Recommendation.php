<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'type',
        'reference_id',
        'reason',
        'priority',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'priority' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function referenced()
    {
        switch ($this->type) {
            case 'food':
                return Foods::find($this->reference_id);
            case 'article':
                return Article::find($this->reference_id);
            case 'tip':
                return Tip::find($this->reference_id);
            default:
                return null;
        }
    }
}

