@extends('dashboard')

@section('title', ($student->name ?? 'Student') . ' — Student Profile')
@section('page_heading', 'Student Profile')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $initials = collect(explode(' ', trim($student->name ?? '')))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<style>
    .profile-page-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .profile-page-title {
        font-size: 21px;
        font-weight: 700;
        color: #111827;
        margin: 0;
        letter-spacing: -0.015em;
    }

    .profile-page-subtitle {
        font-size: 12.5px;
        color: #6b7280;
        margin: 2px 0 0;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.06);
        overflow: hidden;
    }

    .profile-hero-banner {
        padding: 22px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .profile-hero-left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .profile-avatar-lg {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffffff;
        box-shadow: 0 2px 8px rgba(16, 24, 40, 0.12);
        flex-shrink: 0;
    }

    .profile-avatar-placeholder {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background: #ffffff;
        color: #1d4ed8;
        border: 2px solid #c7d2fe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(16, 24, 40, 0.08);
    }

    .profile-meta-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    .profile-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        background: #ffffff;
        color: #1f2937;
        border: 1px solid #dbeafe;
    }

    .profile-details-body {
        padding: 24px;
    }

    .detail-tile {
        background: #f9fafb;
        border: 1px solid #f0f0f0;
        border-radius: 10px;
        padding: 12px 14px;
        height: 100%;
    }

    .detail-label {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        word-break: break-word;
    }

    .detail-empty {
        color: #9ca3af;
        font-weight: 500;
    }
</style>

<div class="profile-page-header">
    <div>
        <h4 class="profile-page-title">{{ $student->name }} — Student Profile</h4>
        <p class="profile-page-subtitle">
            {{ $isAdmin ? 'Complete school student record & academic overview' : 'Your registered student profile details' }}
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2 no-print">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Print
        </button>

        @if($isAdmin)
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to List
            </a>
        @else
            <a href="{{ route('student.profile.edit') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil-square me-1"></i>Edit Profile
            </a>
        @endif
    </div>
</div>

<div class="card profile-card border-0">
    <div class="profile-hero-banner">
        <div class="profile-hero-left">
            @if($student->profile_image)
                <img src="{{ asset('storage/' . $student->profile_image) }}"
                     alt="{{ $student->name }}"
                     class="profile-avatar-lg">
            @else
                <div class="profile-avatar-placeholder">
                    {{ $initials ?: 'ST' }}
                </div>
            @endif

            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="mb-0 fw-bold text-dark fs-5">{{ $student->name }}</h5>
                    <span class="badge bg-primary-subtle text-primary border text-uppercase">
                        School
                    </span>
                    <span class="badge bg-success-subtle text-success border">
                        {{ $student->academic_status ?? 'Active' }}
                    </span>
                </div>
                <div class="text-muted small mt-1">{{ $student->email }}</div>

                <div class="profile-meta-badges">
                    <span class="profile-pill">
                        <i class="bi bi-hash text-primary"></i>
                        Roll: <strong>{{ $student->roll_no ?? '-' }}</strong>
                    </span>

                    <span class="profile-pill">
                        <i class="bi bi-building text-primary"></i>
                        Class: <strong>{{ $student->student_class ?? '-' }}</strong>
                    </span>

                    @if($student->branch)
                        <span class="profile-pill">
                            <i class="bi bi-diagram-3 text-primary"></i>
                            Stream: <strong>{{ $student->branch }}</strong>
                        </span>
                    @endif

                    @if($student->section)
                        <span class="profile-pill">
                            <i class="bi bi-grid-3x3-gap text-primary"></i>
                            Section: <strong>{{ $student->section }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="text-md-end small text-muted">
            <div>Student ID: <strong class="text-dark">#{{ $student->id }}</strong></div>
            <div>Admission Year: <strong class="text-dark">{{ $student->admission_year ?? '-' }}</strong></div>
            @if($student->created_at)
                <div class="mt-1">Added: {{ $student->created_at->format('d M Y') }}</div>
            @endif
        </div>
    </div>

    <div class="profile-details-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">{{ $student->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Roll No / Scholar No</div>
                    <div class="detail-value {{ $student->roll_no ? '' : 'detail-empty' }}">
                        {{ $student->roll_no ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value {{ $student->gender ? '' : 'detail-empty' }}">
                        {{ $student->gender ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-tile">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $student->email }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-tile">
                    <div class="detail-label">Student Mobile</div>
                    <div class="detail-value {{ $student->phone ? '' : 'detail-empty' }}">
                        {{ $student->phone ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-tile">
                    <div class="detail-label">Father / Guardian Name</div>
                    <div class="detail-value {{ $student->guardian_name ? '' : 'detail-empty' }}">
                        {{ $student->guardian_name ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-tile">
                    <div class="detail-label">Guardian Contact</div>
                    <div class="detail-value {{ $student->guardian_phone ? '' : 'detail-empty' }}">
                        {{ $student->guardian_phone ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Class</div>
                    <div class="detail-value {{ $student->student_class ? '' : 'detail-empty' }}">
                        {{ $student->student_class ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Stream (11th–12th)</div>
                    <div class="detail-value {{ $student->branch ? '' : 'detail-empty' }}">
                        {{ $student->branch ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Section</div>
                    <div class="detail-value {{ $student->section ? '' : 'detail-empty' }}">
                        {{ $student->section ? 'Section ' . $student->section : '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Current Admission Year</div>
                    <div class="detail-value {{ $student->admission_year ? '' : 'detail-empty' }}">
                        {{ $student->admission_year ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Previous Admission Year</div>
                    <div class="detail-value {{ $student->previous_admission_year ? '' : 'detail-empty' }}">
                        {{ $student->previous_admission_year ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-tile">
                    <div class="detail-label">Previous School</div>
                    <div class="detail-value {{ $student->previous_details ? '' : 'detail-empty' }}">
                        {{ $student->previous_details ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-tile">
                    <div class="detail-label">Address</div>
                    <div class="detail-value {{ $student->address ? '' : 'detail-empty' }}">
                        {{ $student->address ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@php
    $attRecords = \App\Models\Attendance::where('student_id', $student->id)->get();
    $attTotal = $attRecords->count();
    $attPresent = $attRecords->filter(fn($r) => strtolower(trim((string) ($r->status ?? ''))) === 'present')->count();
    $attAbsent = $attRecords->filter(fn($r) => strtolower(trim((string) ($r->status ?? ''))) === 'absent')->count();
    $attPercent = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 0;

    $schedList = $classSchedules ?? collect();
    $clsTotal = $schedList->count();
    $clsCompleted = $schedList->filter(fn($s) => strtolower(trim((string) ($s->status ?? ''))) === 'completed')->count();
@endphp

<div class="row g-3 mt-3">
    <div class="col-6 col-md-3">
        <div class="detail-tile">
            <div class="detail-label">Total Attendance</div>
            <div class="detail-value">{{ $attTotal }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="detail-tile">
            <div class="detail-label">Present / Absent</div>
            <div class="detail-value">{{ $attPresent }} / {{ $attAbsent }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="detail-tile">
            <div class="detail-label">Attendance %</div>
            <div class="detail-value">{{ $attPercent }}%</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="detail-tile">
            <div class="detail-label">Assigned Classes</div>
            <div class="detail-value">
                {{ $clsTotal }}
                <span class="small text-muted fw-normal">({{ $clsCompleted }} done)</span>
            </div>
        </div>
    </div>
</div>

@if(!empty($student->student_class))
    @php
        $studentClassNorm = strtolower(trim((string) $student->student_class));
        $studentClassNum = preg_match('/(?:class\s*)?(1[0-2]|[1-9])/i', $studentClassNorm, $m) ? $m[1] : null;
        $rawSection = strtoupper(trim((string) ($student->section ?? '')));
        $studentSectionNorm = preg_replace('/^SECTION\s+/i', '', $rawSection);
        $studentBranchNorm = strtolower(trim((string) ($student->branch ?? '')));

        $classSchedules = \App\Models\ClassAssignment::with(['teacher', 'handedOverTo'])
            ->where(function ($q) use ($studentClassNorm, $studentClassNum) {
                if ($studentClassNum) {
                    $q->whereRaw('LOWER(TRIM(class_name)) = ?', ['class ' . $studentClassNum])
                      ->orWhere('class_name', (string) $studentClassNum);
                } else {
                    $q->whereRaw('LOWER(TRIM(class_name)) = ?', [$studentClassNorm]);
                }
            })
            ->when($studentSectionNorm !== '', function ($q) use ($studentSectionNorm) {
                $q->where(function ($sub) use ($studentSectionNorm) {
                    $sub->whereNull('section')
                        ->orWhere('section', '')
                        ->orWhereRaw('UPPER(TRIM(REPLACE(UPPER(section), "SECTION ", ""))) = ?', [$studentSectionNorm]);
                });
            })
            ->when(in_array((int) $studentClassNum, [11, 12], true) && $studentBranchNorm !== '', function ($q) use ($studentBranchNorm) {
                $q->where(function ($sub) use ($studentBranchNorm) {
                    $sub->whereNull('branch')
                        ->orWhere('branch', '')
                        ->orWhereRaw('LOWER(TRIM(branch)) = ?', [$studentBranchNorm]);
                });
            })
            ->orderBy('class_date')
            ->orderBy('time_slot')
            ->get();
    @endphp

    <div class="card profile-card border-0 mt-4">
        <div class="profile-hero-banner py-3">
            <div>
                <h6 class="mb-0 fw-bold text-dark">Class & Section Timetable</h6>
                <small class="text-muted">
                    Assigned schedule for <strong>{{ $student->student_class }}</strong>
                    @if($studentSectionNorm !== '')
                        - <strong>Section {{ $studentSectionNorm }}</strong>
                    @endif
                    @if($student->branch)
                        - <strong>{{ $student->branch }}</strong>
                    @endif
                </small>
            </div>
            <span class="badge bg-primary-subtle text-primary border">
                {{ $classSchedules->count() }} {{ $classSchedules->count() === 1 ? 'Class' : 'Classes' }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Notes</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classSchedules as $idx => $sched)
                        @php
                            $activeTeacherName = (($sched->status ?? '') === 'handed_over' && !empty($sched->handedOverTo))
                                ? $sched->handedOverTo->name . ' (Proxy)'
                                : ($sched->teacher->name ?? 'Assigned Teacher');
                            $status = $sched->status ?? 'scheduled';
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $sched->subject }}</td>
                            <td>{{ $activeTeacherName }}</td>
                            <td>{{ $sched->class_date ? \Carbon\Carbon::parse($sched->class_date)->format('d M Y') : '-' }}</td>
                            <td>{{ $sched->time_slot }}</td>
                            <td class="small text-muted">{{ $sched->notes ?? '-' }}</td>
                            <td class="pe-4">
                                @if($status === 'completed')
                                    <span class="badge bg-success-subtle text-success border">Completed</span>
                                @elseif($status === 'handed_over')
                                    <span class="badge bg-warning-subtle text-warning border">Proxy / Handed Over</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border">Scheduled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No classes scheduled yet for {{ $student->student_class }} {{ $studentSectionNorm ? '(Section ' . $studentSectionNorm . ')' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@php
    $attendanceHistory = \App\Models\Attendance::with(['markedByUser', 'lectureSchedule'])
        ->where('student_id', $student->id)
        ->orderByDesc('attendance_date')
        ->orderBy('lecture_no')
        ->get();
@endphp

<div class="card profile-card border-0 mt-4">
    <div class="profile-hero-banner py-3">
        <div>
            <h6 class="mb-0 fw-bold text-dark">Attendance History (Read-Only)</h6>
            <small class="text-muted">
                Lecture-wise attendance records for <strong>{{ $student->name }}</strong>
            </small>
        </div>
        <span class="badge bg-secondary-subtle text-dark border">
            Read-Only · {{ $attendanceHistory->count() }} {{ $attendanceHistory->count() === 1 ? 'Record' : 'Records' }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Date</th>
                    <th>Lecture / Slot</th>
                    <th>Faculty / Marked By</th>
                    <th>Status</th>
                    <th class="pe-4">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendanceHistory as $idx => $att)
                    @php
                        $statusVal = strtolower(trim((string) ($att->status ?? '')));
                        $slotLabel = $att->lecture_slot
                            ?: ($att->lectureSchedule->title ?? ($att->lecture_no ? 'Lecture ' . $att->lecture_no : '-'));
                        $facultyName = $att->markedByUser->name
                            ?? (is_string($att->marked_by) && !is_numeric($att->marked_by) ? $att->marked_by : '-');
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                        <td>{{ $att->attendance_date ? \Carbon\Carbon::parse($att->attendance_date)->format('d M Y') : '-' }}</td>
                        <td class="fw-semibold text-dark">{{ $slotLabel }}</td>
                        <td>{{ $facultyName }}</td>
                        <td>
                            @if($statusVal === 'present')
                                <span class="badge bg-success-subtle text-success border">Present</span>
                            @elseif($statusVal === 'absent')
                                <span class="badge bg-danger-subtle text-danger border">Absent</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border">{{ ucfirst($att->status ?? 'Unknown') }}</span>
                            @endif
                        </td>
                        <td class="pe-4 small text-muted">{{ $att->remarks ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No attendance records found for {{ $student->name }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

