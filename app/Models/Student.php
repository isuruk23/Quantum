<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
  protected $table = 'students';

    // Your provided table structure does not show created_at / updated_at.
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'profile_photo',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'email',
        'phone',
        'emergency_contact',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_address',
        'next_of_kin_phone',
        'nic_passport',
        'cdc_no',
        'passport_no',
        'civil_status',
        'remarks',
        'qualification',
        'previous_experience',
        'address',
        'date_of_birth',
        'gender',
        'nationality',
        'registration_date',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'registration_date' => 'date',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}