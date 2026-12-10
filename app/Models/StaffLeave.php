<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffLeave extends Model
{
    protected $table = 'staff_leave';

    protected $fillable = ['staff_id', 'leave_date', 'leave_type', 'remarks'];

    protected $casts = ['leave_date' => 'date'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }
}