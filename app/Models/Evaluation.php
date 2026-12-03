<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'evaluator_id',
        'quality_score',
        'timeliness_score',
        'activity_score',
        'contribution_score',
        'total_score',
        'notes',
        'evaluation_date',
        'status',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(Employee::class, 'evaluator_id');
    }

    // Calculate total score automatically
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evaluation) {
            $evaluation->total_score = (
                $evaluation->quality_score +
                $evaluation->timeliness_score +
                $evaluation->activity_score +
                $evaluation->contribution_score
            ) / 4;
        });
    }
}
