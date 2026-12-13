<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LectureSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'lecture_no',
        'title',
        'start_time',
        'end_time',
    ];

    public function getTimeRangeAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5) . ' - ' . substr((string) $this->end_time, 0, 5);
    }
}