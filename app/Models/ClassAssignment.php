<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ClassAssignment extends Model
{
    use HasFactory;

    protected $table = 'class_assignments';

    protected $fillable = [
        'teacher_id',
        'assigned_by',
        'handover_from_assignment_id',
        'handed_over_to_teacher_id',
        'institution_type',
        'class_name',
        'section',
        'branch', // Stream (Science, Commerce, Arts / Humanities) for 11th-12th
        'subject',
        'class_date',
        'time_slot',
        'status',
        'notes',
        'completed_at',
        'handed_over_at',
    ];

    protected $casts = [
        'class_date'     => 'date',
        'completed_at'   => 'datetime',
        'handed_over_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function handedOverTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_over_to_teacher_id');
    }

    public function handoverFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'handover_from_assignment_id');
    }

    public function proxyAssignment(): HasOne
    {
        return $this->hasOne(self::class, 'handover_from_assignment_id');
    }

    public function isProxyClass(): bool
    {
        return !is_null($this->handover_from_assignment_id);
    }

    public function scopeForTeacher($query, int $teacherId)
    {
        return $query->where(function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId)
              ->orWhere('handed_over_to_teacher_id', $teacherId);
        });
    }

    public function scopeForStudentClass($query, ?string $className, ?string $section = null, ?string $branch = null)
    {
        $query->where('institution_type', 'school');

        if ($className) {
            $cleanClass = trim($className);
            $classNum = preg_match('/(?:class\s*)?(1[0-2]|[1-9])/i', $cleanClass, $m) ? $m[1] : null;

            $query->where(function ($q) use ($cleanClass, $classNum) {
                if ($classNum) {
                    $q->whereRaw('LOWER(TRIM(class_name)) = ?', ['class ' . $classNum])
                      ->orWhere('class_name', (string) $classNum);
                } else {
                    $q->whereRaw('LOWER(TRIM(class_name)) = ?', [strtolower($cleanClass)]);
                }
            });
        }

        if (!empty($section)) {
            $cleanSection = strtoupper(trim((string) preg_replace('/^SECTION\s+/i', '', $section)));
            $query->where(function ($sub) use ($cleanSection) {
                $sub->whereNull('section')
                    ->orWhere('section', '')
                    ->orWhereRaw('UPPER(TRIM(REPLACE(UPPER(section), "SECTION ", ""))) = ?', [$cleanSection]);
            });
        }

        if (!empty($branch)) {
            $cleanBranch = strtolower(trim($branch));
            $query->where(function ($sub) use ($cleanBranch) {
                $sub->whereNull('branch')
                    ->orWhere('branch', '')
                    ->orWhereRaw('LOWER(TRIM(branch)) = ?', [$cleanBranch]);
            });
        }

        return $query;
    }
}