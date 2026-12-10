<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    protected $fillable = [
        'exam_id', 'enrollment_id', 'marks_obtained', 'grade', 'remarks',
    ];

    protected $casts = ['marks_obtained' => 'decimal:2'];

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class, 'exam_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}