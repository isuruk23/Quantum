<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'enrollment_id', 'student_name', 'course_name', 'certificate_no',
        'issue_date', 'completion_date', 'grade', 'final_marks', 'issued_by',
        'certificate_text', 'qr_code', 'uploaded_to_website', 'upload_date',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'completion_date' => 'date',
        'upload_date' => 'date',
        'final_marks' => 'decimal:2',
        'uploaded_to_website' => 'boolean',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}