<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendance';

    protected $fillable = [
        'enrollment_id', 'attendance_date', 'status', 'remarks',
        'check_in_time', 'check_out_time',
    ];

    protected $casts = ['attendance_date' => 'date'];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}