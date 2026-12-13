<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LectureSchedule;
use App\Models\SchoolHoliday;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    private function isAdminUser(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }
        $role = strtolower((string) ($user->role ?? $user->user_type ?? ''));
        if (in_array($role, ['admin', 'super_admin', 'superadmin', 'administrator'], true)) {
            return true;
        }
        if (isset($user->is_admin) && (bool) $user->is_admin) {
            return true;
        }
        return false;
    }
    private function ensureDefaultLectures(): void
    {
        if (LectureSchedule::query()->count() > 0) {
            return;
        }

        $defaults = [
            ['lecture_no' => 1, 'title' => 'Lecture 1', 'start_time' => '08:00:00', 'end_time' => '08:45:00'],
            ['lecture_no' => 2, 'title' => 'Lecture 2', 'start_time' => '08:45:00', 'end_time' => '09:30:00'],
            ['lecture_no' => 3, 'title' => 'Lecture 3', 'start_time' => '09:30:00', 'end_time' => '10:15:00'],
            ['lecture_no' => 4, 'title' => 'Lecture 4', 'start_time' => '10:30:00', 'end_time' => '11:15:00'],
            ['lecture_no' => 5, 'title' => 'Lecture 5', 'start_time' => '11:15:00', 'end_time' => '12:00:00'],
            ['lecture_no' => 6, 'title' => 'Lecture 6', 'start_time' => '12:00:00', 'end_time' => '12:45:00'],
        ];

        foreach ($defaults as $row) {
            LectureSchedule::create($row);
        }
    }

    private function activeStudentsQuery()
    {
        return Student::query()->where(function ($q) {
            $q->whereNull('academic_status')
                ->orWhereNotIn(DB::raw('LOWER(academic_status)'), ['inactive', 'left', 'passed_out', 'suspended']);
        });
    }

    /**
     * Class-wise Present & Absent Breakdown + Admin Lecture Timing & School Holidays
     */
    public function index(Request $request): View
    {
        $this->ensureDefaultLectures();

        $date = $request->input('date', now()->toDateString());
        $selectedClass = trim((string) $request->input('student_class', ''));
        $selectedSection = trim((string) $request->input('section', ''));
        $selectedLecture = (int) $request->input('lecture_no', 1);

        $classesList = $this->activeStudentsQuery()
            ->whereNotNull('student_class')
            ->where('student_class', '!=', '')
            ->distinct()
            ->orderBy('student_class')
            ->pluck('student_class');

        $sectionsByClass = $this->activeStudentsQuery()
            ->whereNotNull('student_class')
            ->where('student_class', '!=', '')
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->select('student_class', 'section')
            ->distinct()
            ->orderBy('section')
            ->get()
            ->groupBy('student_class')
            ->map(fn ($items) => $items->pluck('section')->values()->all())
            ->toArray();

        $students = $this->activeStudentsQuery()
            ->when($selectedClass !== '', fn ($q) => $q->where('student_class', $selectedClass))
            ->when($selectedSection !== '', fn ($q) => $q->where('section', $selectedSection))
            ->orderBy('student_class')
            ->orderBy('section')
            ->orderBy('roll_no')
            ->orderBy('name')
            ->get();

        $attendanceMap = Attendance::query()
            ->whereDate('attendance_date', $date)
            ->where('lecture_no', $selectedLecture)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $classGroups = $students->groupBy(function ($s) {
            $cls = trim((string) ($s->student_class ?? 'Class'));
            $sec = trim((string) ($s->section ?? ''));
            return $sec !== '' ? "{$cls} - {$sec}" : $cls;
        });

        $classSummary = [];
        $totalPresent = 0;
        $totalAbsent = 0;

        foreach ($classGroups as $label => $groupStudents) {
            $p = 0;
            $a = 0;
            foreach ($groupStudents as $st) {
                $att = $attendanceMap->get($st->id);
                if ($att && $att->status === 'absent') {
                    $a++;
                } elseif ($att && $att->status === 'present') {
                    $p++;
                }
            }
            $recorded = $p + $a;
            $rate = $recorded > 0 ? round(($p / $recorded) * 100, 1) . '%' : 'N/A';
            $first = $groupStudents->first();

            $classSummary[] = [
                'class_label'    => $label,
                'student_class'  => $first->student_class ?? '',
                'section'        => $first->section ?? '',
                'total_students' => $groupStudents->count(),
                'present'        => $p,
                'absent'         => $a,
                'rate'           => $rate,
            ];

            $totalPresent += $p;
            $totalAbsent += $a;
        }

        $totalRecorded = $totalPresent + $totalAbsent;
        $overallRate = $totalRecorded > 0 ? round(($totalPresent / $totalRecorded) * 100, 1) . '%' : 'N/A';

        $lectures = LectureSchedule::query()->orderBy('lecture_no')->get();
        $holidays = SchoolHoliday::query()->orderByDesc('holiday_date')->limit(15)->get();

        $isAdmin = $this->isAdminUser();

        return view('attendance.index', compact(
            'date',
            'selectedClass',
            'selectedSection',
            'selectedLecture',
            'classesList',
            'sectionsByClass',
            'classSummary',
            'totalPresent',
            'totalAbsent',
            'overallRate',
            'lectures',
            'holidays',
            'isAdmin'
        ));
    }

    /**
     * Save or update school lecture timings (Admin)
     */
    public function saveSchedule(Request $request): RedirectResponse
    {
        if (!$this->isAdminUser()) {
            abort(403, 'Only Admin can manage lecture timings or school holidays.');
        }

        $data = $request->validate([
            'lecture_no' => ['required', 'integer', 'min:1', 'max:15'],
            'title'      => ['required', 'string', 'max:80'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i'],
        ]);

        LectureSchedule::updateOrCreate(
            ['lecture_no' => (int) $data['lecture_no']],
            [
                'title'      => trim($data['title']),
                'start_time' => $data['start_time'] . ':00',
                'end_time'   => $data['end_time'] . ':00',
            ]
        );

        return back()->with('success', "Lecture {$data['lecture_no']} timing saved ({$data['start_time']} - {$data['end_time']}).");
    }

    /**
     * Teacher Mark & Edit Attendance (Class -> Auto Sections -> Lecture -> Present/Absent)
     */
    public function markForm(Request $request): View
    {
        $this->ensureDefaultLectures();

        $date = $request->input('date', now()->toDateString());
        $selectedClass = trim((string) $request->input('student_class', ''));
        $selectedSection = trim((string) $request->input('section', ''));
        $selectedLecture = (int) $request->input('lecture_no', 1);

        $classesList = $this->activeStudentsQuery()
            ->whereNotNull('student_class')
            ->where('student_class', '!=', '')
            ->distinct()
            ->orderBy('student_class')
            ->pluck('student_class');

        if ($selectedClass === '' && $classesList->isNotEmpty()) {
            $selectedClass = $classesList->first();
        }

        $sectionsByClass = $this->activeStudentsQuery()
            ->whereNotNull('student_class')
            ->where('student_class', '!=', '')
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->select('student_class', 'section')
            ->distinct()
            ->orderBy('section')
            ->get()
            ->groupBy('student_class')
            ->map(fn ($items) => $items->pluck('section')->values()->all())
            ->toArray();

        $currentSections = $sectionsByClass[$selectedClass] ?? [];
        if ($selectedSection !== '' && !in_array($selectedSection, $currentSections, true)) {
            $selectedSection = '';
        }

        $lectures = LectureSchedule::query()->orderBy('lecture_no')->get();
        $activeLecture = $lectures->firstWhere('lecture_no', $selectedLecture) ?? $lectures->first();
        if ($activeLecture) {
            $selectedLecture = (int) $activeLecture->lecture_no;
        }

        $students = collect();
        $records = collect();

        if ($selectedClass !== '') {
            $students = $this->activeStudentsQuery()
                ->where('student_class', $selectedClass)
                ->when($selectedSection !== '', fn ($q) => $q->where('section', $selectedSection))
                ->orderBy('roll_no')
                ->orderBy('name')
                ->get();

            $records = Attendance::query()
                ->whereDate('attendance_date', $date)
                ->where('lecture_no', $selectedLecture)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        $holidayForDate = SchoolHoliday::query()->whereDate('holiday_date', $date)->first();

        return view('attendance.mark', compact(
            'date',
            'selectedClass',
            'selectedSection',
            'selectedLecture',
            'activeLecture',
            'classesList',
            'sectionsByClass',
            'currentSections',
            'lectures',
            'students',
            'records',
            'holidayForDate'
        ));
    }

    /**
     * Save or Update Attendance (Present / Absent only per student row)
     */
    public function saveMark(Request $request): RedirectResponse
    {
        $this->ensureDefaultLectures();

        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'student_class'   => ['required', 'string', 'max:60'],
            'section'         => ['nullable', 'string', 'max:30'],
            'lecture_no'      => ['required', 'integer', 'min:1', 'max:15'],
            'statuses'        => ['required', 'array'],
            'statuses.*'      => ['required', 'in:present,absent'],
            'remarks'         => ['nullable', 'array'],
            'remarks.*'       => ['nullable', 'string', 'max:255'],
        ]);

        $lecture = LectureSchedule::query()->where('lecture_no', (int) $validated['lecture_no'])->first();
        $slotLabel = $lecture ? ($lecture->title . ' (' . $lecture->time_range . ')') : ('Lecture ' . $validated['lecture_no']);

        $userId = Auth::id();
        $date = Carbon::parse($validated['attendance_date'])->toDateString();

        DB::transaction(function () use ($validated, $date, $userId, $slotLabel) {
            foreach ($validated['statuses'] as $studentId => $status) {
                $studentId = (int) $studentId;
                if ($studentId <= 0) {
                    continue;
                }

                $remark = isset($validated['remarks'][$studentId])
                    ? trim((string) $validated['remarks'][$studentId])
                    : null;

                $existing = Attendance::query()
                    ->where('student_id', $studentId)
                    ->whereDate('attendance_date', $date)
                    ->where('lecture_no', (int) $validated['lecture_no'])
                    ->first();

                $payload = [
                    'student_class' => trim($validated['student_class']),
                    'section'       => isset($validated['section']) && trim((string) $validated['section']) !== ''
                        ? trim((string) $validated['section'])
                        : null,
                    'lecture_slot'  => $slotLabel,
                    'status'        => $status,
                    'remarks'       => $remark !== '' ? $remark : null,
                    'updated_by'    => $userId,
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    Attendance::create(array_merge($payload, [
                        'student_id'      => $studentId,
                        'attendance_date' => $date,
                        'lecture_no'      => (int) $validated['lecture_no'],
                        'marked_by'       => $userId,
                    ]));
                }
            }
        });

        return redirect()
            ->route('attendance.mark', [
                'date'          => $date,
                'student_class' => $validated['student_class'],
                'section'       => $validated['section'] ?? '',
                'lecture_no'    => (int) $validated['lecture_no'],
            ])
            ->with('success', "Saved {$slotLabel} attendance for {$validated['student_class']} on {$date}.");
    }

    /**
     * Pure School Holiday (applies to school calendar & student view)
     */
    public function deleteSchedule(int $id): RedirectResponse
    {
        if (!$this->isAdminUser()) {
            abort(403, 'Only Admin can manage lecture timings.');
        }

        LectureSchedule::query()->whereKey($id)->delete();
        return back()->with('success', 'Lecture timing removed.');
    }

    public function deleteHoliday(int $id): RedirectResponse
    {
        if (!$this->isAdminUser()) {
            abort(403, 'Only Admin can manage school holidays.');
        }

        SchoolHoliday::query()->whereKey($id)->delete();
        return back()->with('success', 'School holiday removed.');
    }
    public function storeHoliday(Request $request): RedirectResponse
    {
        if (!$this->isAdminUser()) {
            abort(403, 'Only Admin can manage lecture timings or school holidays.');
        }

        $data = $request->validate([
            'holiday_date' => ['required', 'date'],
            'title'        => ['required', 'string', 'max:150'],
            'type'         => ['required', 'in:holiday,sunday_off,event'],
        ]);

        $date = Carbon::parse($data['holiday_date'])->toDateString();

        SchoolHoliday::updateOrCreate(
            ['holiday_date' => $date],
            ['title' => trim($data['title']), 'type' => $data['type']]
        );

        return back()->with('success', "School holiday '{$data['title']}' saved for {$date}.");
    }

    /**
     * Student View — Real Recorded Attendance & School Holidays Only
     */
    public function studentView(Request $request): View
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $studentsList = Student::query()->orderBy('student_class')->orderBy('roll_no')->orderBy('name')->get();

        $selectedStudentId = $request->input('student_id');
        $student = null;

        if ($selectedStudentId) {
            $student = $studentsList->firstWhere('id', (int) $selectedStudentId);
        } elseif (Auth::check()) {
            $student = $studentsList->firstWhere('user_id', Auth::id())
                ?? $studentsList->firstWhere('email', Auth::user()->email);
        }
        if (!$student && $studentsList->isNotEmpty()) {
            $student = $studentsList->first();
        }

        $records = collect();
        if ($student) {
            $records = Attendance::query()
                ->where('student_id', $student->id)
                ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderBy('attendance_date')
                ->orderBy('lecture_no')
                ->get();
        }

        $holidays = SchoolHoliday::query()
            ->whereBetween('holiday_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('holiday_date')
            ->get();

        $presentCount = $records->where('status', 'present')->count();
        $absentCount = $records->where('status', 'absent')->count();
        $holidayCount = $holidays->count();
        $totalMarked = $presentCount + $absentCount;
        $realPercentage = $totalMarked > 0 ? round(($presentCount / $totalMarked) * 100, 1) . '%' : 'N/A';

        return view('attendance.student', compact(
            'month',
            'studentsList',
            'student',
            'records',
            'holidays',
            'presentCount',
            'absentCount',
            'holidayCount',
            'totalMarked',
            'realPercentage'
        ));
    }
}