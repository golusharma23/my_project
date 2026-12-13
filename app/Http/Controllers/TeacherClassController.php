<?php

namespace App\Http\Controllers;

use App\Models\ClassAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherClassController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized: Admin access required.');
        }
    }

    private function ensureTeacher(): User
    {
        $teacher = Auth::user();
        if (!$teacher || $teacher->role !== 'teacher') {
            abort(403, 'Unauthorized: Teacher access required.');
        }

        return $teacher;
    }

    private function classNumber(string $className): ?int
    {
        if (preg_match('/(?:^|\b)(?:class\s*)?(1[0-2]|[1-9])(?:st|nd|rd|th)?(?:\b|$)/i', trim($className), $m)) {
            return (int) $m[1];
        }

        return null;
    }

    private function normalizeClass(string $className): string
    {
        $num = $this->classNumber($className);

        return $num !== null ? 'Class ' . $num : trim($className);
    }

    private function isSeniorSecondary(string $className): bool
    {
        $num = $this->classNumber($className);
        if ($num !== null) {
            return in_array($num, [11, 12], true);
        }

        return (bool) preg_match('/(?:^|\b)(11|12|xi|xii)(?:st|nd|rd|th|\b)/i', trim($className));
    }

    private function restrictedToEight(?User $teacher): bool
    {
        if (!$teacher) {
            return false;
        }

        $raw = is_array($teacher->assigned_classes)
            ? implode(', ', $teacher->assigned_classes)
            : (string) ($teacher->assigned_classes ?? '');

        $scope = strtolower(trim($raw));
        if ($scope === '') {
            return false;
        }

        return (bool) preg_match('/(?:^|\b)(?:class\s*)?1(?:st)?\s*(?:to|-|–)\s*(?:class\s*)?8(?:th)?(?:\b|$)/', $scope);
    }

    private function cleanSlot(string $slot): string
    {
        return strtolower(preg_replace('/\s+/', ' ', trim($slot)));
    }

    public function schoolIndex()
    {
        $this->ensureAdmin();

        $teachers = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        $assignments = ClassAssignment::with('teacher')
            ->latest('class_date')
            ->latest('id')
            ->paginate(20);

        return view('admin.school_teacher_assignments', compact('teachers', 'assignments'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'teacher_id'       => 'required|exists:users,id',
            'class_name'       => 'required|string|max:100',
            'section'          => 'nullable|string|max:30',
            'subject'          => 'required|string|max:150',
            'class_date'       => 'required|date',
            'time_slot'        => 'required|string|max:80',
            'notes'            => 'nullable|string',
        ]);

        $teacher = User::findOrFail($data['teacher_id']);
        $classNum = $this->classNumber($data['class_name']);
        $className = $this->normalizeClass($data['class_name']);

        if ($this->restrictedToEight($teacher) && $classNum !== null && $classNum > 8) {
            return back()->withInput()->withErrors([
                'class_name' => "{$teacher->name} is restricted to Classes 1–8 and cannot be assigned {$className}.",
            ]);
        }

        $section = strtoupper(trim((string) ($data['section'] ?? '')));
        $slot = $this->cleanSlot($data['time_slot']);
        $isSenior = $this->isSeniorSecondary($className);

        $teacherBusy = ClassAssignment::where(fn ($q) => $q->where('teacher_id', $teacher->id)->orWhere('handed_over_to_teacher_id', $teacher->id))
            ->whereDate('class_date', $data['class_date'])
            ->whereRaw('LOWER(TRIM(time_slot)) = ?', [$slot])
            ->exists();

        if ($teacherBusy) {
            return back()->withInput()->withErrors([
                'time_slot' => "{$teacher->name} already has a class scheduled on {$data['class_date']} in slot \"{$data['time_slot']}\".",
            ]);
        }

        $classBusy = ClassAssignment::whereDate('class_date', $data['class_date'])
            ->whereRaw('LOWER(TRIM(time_slot)) = ?', [$slot])
            ->where(function ($q) use ($className, $classNum) {
                $q->whereRaw('LOWER(TRIM(class_name)) = ?', [strtolower($className)]);
                if ($classNum !== null) {
                    $q->orWhere('class_name', (string) $classNum);
                }
            })
            ->when($section !== '', fn ($q) => $q->whereRaw('UPPER(TRIM(COALESCE(section, ""))) = ?', [$section]))
            ->exists();

        if ($classBusy) {
            $secText = $section !== '' ? " (Sec {$section})" : '';
            return back()->withInput()->withErrors([
                'class_name' => "{$className}{$secText} already has another class assigned in slot \"{$data['time_slot']}\" on {$data['class_date']}.",
            ]);
        }

        ClassAssignment::create([
            ...$data,
            'class_name'  => $className,
            'section'     => $section !== '' ? $section : null,
            'time_slot'   => trim((string) $data['time_slot']),
            'assigned_by' => Auth::id(),
            'status'      => 'scheduled',
        ]);

        return back()->with('success', 'School class assignment created successfully.');
    }

    public function destroy(int $id)
    {
        $this->ensureAdmin();
        ClassAssignment::findOrFail($id)->delete();

        return back()->with('success', 'Class assignment removed successfully.');
    }

    public function myClasses()
    {
        $teacher = $this->ensureTeacher();

        $assignments = ClassAssignment::with(['teacher', 'handedOverTo', 'handoverFrom.teacher'])
            ->where(fn ($q) => $q->where('teacher_id', $teacher->id)->orWhere('handed_over_to_teacher_id', $teacher->id))
            ->orderByDesc('class_date')
            ->orderBy('time_slot')
            ->paginate(15);

        $otherTeachers = User::where('role', 'teacher')
            ->where('id', '!=', $teacher->id)
            ->orderBy('name')
            ->get();

        return view('teachers.my_classes', compact('assignments', 'otherTeachers', 'teacher'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $teacher = $this->ensureTeacher();

        $assignment = ClassAssignment::where(fn ($q) => $q->where('teacher_id', $teacher->id)->orWhere('handed_over_to_teacher_id', $teacher->id))
            ->findOrFail($id);

        $data = $request->validate([
            'status'         => ['required', 'in:scheduled,completed,handed_over'],
            'handed_over_to' => ['nullable', 'exists:users,id'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ]);

        $handedOverToId = null;
        $handedOverAt = null;
        $completedAt = null;

        if ($data['status'] === 'handed_over') {
            if (empty($data['handed_over_to'])) {
                return back()->withErrors(['handed_over_to' => 'Please select a teacher to hand over this class to.']);
            }

            if ((int) $data['handed_over_to'] === (int) $teacher->id) {
                return back()->withErrors(['handed_over_to' => 'You cannot hand over a class to yourself.']);
            }

            $targetSlot = $this->cleanSlot((string) $assignment->time_slot);
            $targetDate = $assignment->class_date ? Carbon::parse($assignment->class_date)->format('Y-m-d') : null;

            $targetBusy = ClassAssignment::where('id', '!=', $assignment->id)
                ->where(fn ($q) => $q->where('teacher_id', (int) $data['handed_over_to'])->orWhere('handed_over_to_teacher_id', (int) $data['handed_over_to']))
                ->when($targetDate, fn ($q) => $q->whereDate('class_date', $targetDate))
                ->whereRaw('LOWER(TRIM(time_slot)) = ?', [$targetSlot])
                ->exists();

            if ($targetBusy) {
                return back()->withErrors(['handed_over_to' => 'Selected teacher already has a class in this date and time slot.']);
            }

            $handedOverToId = (int) $data['handed_over_to'];
            $handedOverAt = now();
        } elseif ($data['status'] === 'completed') {
            $completedAt = $assignment->completed_at ?? now();
        }

        $notes = array_key_exists('notes', $data)
            ? (trim((string) $data['notes']) !== '' ? trim((string) $data['notes']) : null)
            : $assignment->notes;

        $assignment->update([
            'status'                     => $data['status'],
            'handed_over_to_teacher_id' => $handedOverToId,
            'handed_over_at'             => $handedOverAt,
            'completed_at'               => $completedAt,
            'notes'                      => $notes,
        ]);

        return back()->with('success', 'Class details, status, and handover updated successfully.');
    }
}