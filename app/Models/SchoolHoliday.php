<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'holiday_date',
        'title',
        'type',
    ];

    protected $casts = [
        'holiday_date' => 'date',
    ];
}