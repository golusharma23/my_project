<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'roll_no',
        'institution_type',
        'student_class',
        'email',
        'phone',
        'guardian_name',
        'guardian_phone',
        'gender',
        'branch', // Stream (PCM, PCB, Commerce, Arts) for 11th-12th
        'section',
        'admission_year',
        'previous_admission_year',
        'previous_details',
        'academic_status',
        'address',
        'profile_image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}