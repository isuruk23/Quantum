<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'course_code', 'course_name', 'duration_value', 'duration_unit',
        'total_fee', 'registration_fee', 'payment_plan_type',
        'installment_count', 'description', 'status',
    ];

    protected $casts = [
        'total_fee' => 'decimal:2',
        'registration_fee' => 'decimal:2',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
}